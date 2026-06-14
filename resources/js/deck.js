import * as THREE from 'three'
import { OrbitControls } from 'three/examples/jsm/controls/OrbitControls.js'
import { GLTFLoader } from 'three/examples/jsm/loaders/GLTFLoader.js'

let deckMesh = null
let deckMaterials = []      // all materials (for color/effect)
let surfaceMaterials = []   // only the main surface material(s) (for texture)
let surfaceMeshes = []      // actual mesh references for UV manipulation
let originalUVsMap = new Map() // backup original UVs per mesh
let currentTexture = null
let currentImageDataUrl = null   // uploaded image data URL
let currentTextSettings = null   // { text, fontSize, color }
window._uploadedFile = null      // preserve File object for form submission

document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('deck-canvas')
    if (!container) return

    /* =========================
       THREE.JS SCENE SETUP
    ========================= */
    const scene = new THREE.Scene()

    const camera = new THREE.PerspectiveCamera(
        45,
        container.clientWidth / container.clientHeight,
        0.1,
        100
    )
    camera.position.set(2, 4, 4)

    const renderer = new THREE.WebGLRenderer({
        antialias: true,
        alpha: true
    })

    renderer.setSize(container.clientWidth, container.clientHeight)
    renderer.setPixelRatio(window.devicePixelRatio)
    container.appendChild(renderer.domElement)

    const controls = new OrbitControls(camera, renderer.domElement)
    controls.enableDamping = true
    controls.dampingFactor = 0.05
    controls.target.set(0, 0, 0)

    scene.add(new THREE.AmbientLight(0xffffff, 0.8))
    const dirLight = new THREE.DirectionalLight(0xffffff, 1)
    dirLight.position.set(5, 10, 5)
    scene.add(dirLight)

    // Load 3D Model
    const loader = new GLTFLoader()
    loader.load('/models/deck.glb', (gltf) => {
        deckMesh = gltf.scene

        deckMaterials = []
        surfaceMaterials = []

        // Collect all meshes with metadata
        const meshList = []
        deckMesh.traverse((child) => {
            if (child.isMesh) {
                child.material = child.material.clone()
                deckMaterials.push(child.material)

                const vertexCount = child.geometry.attributes.position
                    ? child.geometry.attributes.position.count
                    : 0

                meshList.push({
                    mesh: child,
                    material: child.material,
                    name: child.name,
                    vertices: vertexCount
                })

                console.log(`Mesh: "${child.name}" — ${vertexCount} vertices`)
            }
        })

        // Identify main surface mesh(es) — use the mesh with most vertices
        // (the deck board surface is typically the largest geometry)
        if (meshList.length > 0) {
            meshList.sort((a, b) => b.vertices - a.vertices)

            if (meshList.length === 1) {
                // Single mesh model: use it for everything
                surfaceMaterials = [...deckMaterials]
                surfaceMeshes = [meshList[0].mesh]
            } else {
                // Multi-mesh model: use the largest mesh as the surface
                surfaceMaterials.push(meshList[0].material)
                surfaceMeshes.push(meshList[0].mesh)
            }

            // Backup original UVs for each surface mesh
            surfaceMeshes.forEach(mesh => {
                const uv = mesh.geometry.attributes.uv
                if (uv) {
                    originalUVsMap.set(mesh, uv.array.slice())
                }
            })

            console.log(`Selected surface mesh: "${meshList[0].name}" (${meshList[0].vertices} verts)`)
        }

        scene.add(deckMesh)

        const box = new THREE.Box3().setFromObject(deckMesh)
        const size = box.getSize(new THREE.Vector3())
        const center = box.getCenter(new THREE.Vector3())

        deckMesh.position.sub(center)

        const maxDim = Math.max(size.x, size.y, size.z)
        const scale = 3 / maxDim
        deckMesh.scale.setScalar(scale)

        const boxAfter = new THREE.Box3().setFromObject(deckMesh)
        const centerAfter = boxAfter.getCenter(new THREE.Vector3())
        deckMesh.position.sub(centerAfter)

        controls.target.set(0, 0, 0)
        controls.update()
    })

    // Resize handler
    window.addEventListener('resize', () => {
        camera.aspect = container.clientWidth / container.clientHeight
        camera.updateProjectionMatrix()
        renderer.setSize(container.clientWidth, container.clientHeight)
    })

    // Animation loop
    function animate() {
        requestAnimationFrame(animate)
        controls.update()
        renderer.render(scene, camera)
    }
    animate()


    /* =========================
       COLOR PICKER
    ========================= */
    const colorInput = document.getElementById('colorInput')
    const colorPreview = document.getElementById('colorPreview')

    if (colorInput) {
        colorInput.addEventListener('input', function () {
            colorPreview.style.backgroundColor = this.value
            if (window.setDeckColor) window.setDeckColor(this.value)
        })
    }


    /* =========================
       EFFECT SELECTOR
    ========================= */
    const effectCards = document.querySelectorAll('.effect-card')
    const effectPreview = document.getElementById('effectPreview')

    effectCards.forEach(card => {
        card.addEventListener('click', function () {
            const effect = this.getAttribute('data-effect')

            effectCards.forEach(c => c.classList.remove('active'))
            this.classList.add('active')

            effectPreview.className = 'effect-preview'
            effectPreview.classList.add(effect + '-preview')

            if (window.setDeckEffect) {
                window.setDeckEffect(effect)
            }
        })
    })


    /* =========================
       IMAGE UPLOAD HELPERS
    ========================= */
    const MAX_FILE_SIZE = 2 * 1024 * 1024 // 2 MB
    const ALLOWED_TYPES = ['image/jpeg', 'image/png']

    function showUploadError(message) {
        const toast = document.getElementById('uploadErrorToast')
        const msg = document.getElementById('uploadErrorMessage')
        if (!toast || !msg) return

        msg.textContent = message
        toast.classList.remove('hidden')

        // Auto dismiss after 4s
        clearTimeout(toast._timer)
        toast._timer = setTimeout(() => {
            toast.classList.add('hidden')
        }, 4000)
    }

    function validateAndUpload(file) {
        if (!file) return

        if (!ALLOWED_TYPES.includes(file.type)) {
            showUploadError('Invalid format. Please use JPG or PNG only.')
            return
        }

        if (file.size > MAX_FILE_SIZE) {
            const sizeMB = (file.size / (1024 * 1024)).toFixed(1)
            showUploadError(`File too large (${sizeMB} MB). Maximum size is 2 MB.`)
            return
        }

        if (window.setDeckTexture) {
            window._uploadedFile = file  // preserve for form submission
            window.setDeckTexture(file)
        }
    }


    /* =========================
       IMAGE UPLOAD
    ========================= */
    const imageUpload = document.getElementById('imageUpload')

    if (imageUpload) {
        imageUpload.addEventListener('change', function (e) {
            const file = e.target.files[0]
            validateAndUpload(file)
            this.value = '' // reset so same file can be re-selected
        })
    }


    /* =========================
       DRAG & DROP
    ========================= */
    const dropOverlay = document.getElementById('dropOverlay')
    let dragCounter = 0

    document.addEventListener('dragenter', function (e) {
        e.preventDefault()
        dragCounter++
        if (dragCounter === 1) {
            dropOverlay.classList.remove('hidden')
        }
    })

    document.addEventListener('dragleave', function () {
        dragCounter--
        if (dragCounter === 0) {
            dropOverlay.classList.add('hidden')
        }
    })

    document.addEventListener('dragover', function (e) {
        e.preventDefault()
    })

    document.addEventListener('drop', function (e) {
        e.preventDefault()
        dragCounter = 0
        dropOverlay.classList.add('hidden')

        const file = e.dataTransfer.files[0]
        validateAndUpload(file)
    })


    /* =========================
       WRAP CONTROLS
    ========================= */
    const wrapControls = document.getElementById('wrapControls')
    const wrapPreview = document.getElementById('wrapPreview')
    const offsetXSlider = document.getElementById('offsetX')
    const offsetYSlider = document.getElementById('offsetY')
    const scaleSlider = document.getElementById('textureScale')
    const rotationSlider = document.getElementById('textureRotation')
    const toggleRepeatBtn = document.getElementById('toggleRepeat')
    const resetWrapBtn = document.getElementById('resetWrap')
    const removeImageBtn = document.getElementById('removeImage')

    const offsetXValue = document.getElementById('offsetXValue')
    const offsetYValue = document.getElementById('offsetYValue')
    const scaleValue = document.getElementById('scaleValue')
    const rotationValue = document.getElementById('rotationValue')

    function updateTextureTransform() {
        if (!currentTexture) return

        const ox = parseFloat(offsetXSlider.value) / 100
        const oy = parseFloat(offsetYSlider.value) / 100
        const s = parseFloat(scaleSlider.value) / 100
        const r = parseFloat(rotationSlider.value) * (Math.PI / 180)

        currentTexture.offset.set(ox, oy)
        currentTexture.repeat.set(s, s)
        currentTexture.rotation = r
        currentTexture.center.set(0.5, 0.5)
        currentTexture.needsUpdate = true

        offsetXValue.textContent = offsetXSlider.value
        offsetYValue.textContent = offsetYSlider.value
        scaleValue.textContent = (parseFloat(scaleSlider.value) / 100).toFixed(1)
        rotationValue.textContent = rotationSlider.value + '°'
    }

    if (offsetXSlider) offsetXSlider.addEventListener('input', updateTextureTransform)
    if (offsetYSlider) offsetYSlider.addEventListener('input', updateTextureTransform)
    if (scaleSlider) scaleSlider.addEventListener('input', updateTextureTransform)
    if (rotationSlider) rotationSlider.addEventListener('input', updateTextureTransform)

    if (toggleRepeatBtn) {
        toggleRepeatBtn.addEventListener('click', () => {
            const isActive = toggleRepeatBtn.getAttribute('data-active') === 'true'
            toggleRepeatBtn.setAttribute('data-active', !isActive)

            if (currentTexture) {
                if (!isActive) {
                    currentTexture.wrapS = THREE.RepeatWrapping
                    currentTexture.wrapT = THREE.RepeatWrapping
                } else {
                    currentTexture.wrapS = THREE.ClampToEdgeWrapping
                    currentTexture.wrapT = THREE.ClampToEdgeWrapping
                }
                currentTexture.needsUpdate = true
            }
        })
    }

    if (resetWrapBtn) {
        resetWrapBtn.addEventListener('click', () => {
            offsetXSlider.value = 0
            offsetYSlider.value = 0
            scaleSlider.value = 100
            rotationSlider.value = 0
            toggleRepeatBtn.setAttribute('data-active', 'false')

            if (currentTexture) {
                currentTexture.wrapS = THREE.ClampToEdgeWrapping
                currentTexture.wrapT = THREE.ClampToEdgeWrapping
            }

            updateTextureTransform()
        })
    }

    if (removeImageBtn) {
        removeImageBtn.addEventListener('click', () => {
            currentImageDataUrl = null
            window._uploadedFile = null  // clear stored file

            if (currentTextSettings) {
                // Text is still active — rebuild composite on plain bg (no image)
                buildCompositeTexture()
            } else {
                // No text either — fully clear material
                surfaceMaterials.forEach(mat => {
                    if (mat.map) {
                        mat.map.dispose()
                        mat.map = null
                        mat.needsUpdate = true
                    }
                })

                // Restore original UVs
                surfaceMeshes.forEach(mesh => {
                    const origUV = originalUVsMap.get(mesh)
                    if (origUV) {
                        mesh.geometry.setAttribute('uv', new THREE.BufferAttribute(new Float32Array(origUV), 2))
                        mesh.geometry.attributes.uv.needsUpdate = true
                    }
                })
                currentTexture = null
            }

            if (wrapControls) wrapControls.classList.add('hidden')

            if (wrapPreview) {
                wrapPreview.innerHTML = `
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                `
            }

            offsetXSlider.value = 0
            offsetYSlider.value = 0
            scaleSlider.value = 100
            rotationSlider.value = 0
            toggleRepeatBtn.setAttribute('data-active', 'false')
            offsetXValue.textContent = '0'
            offsetYValue.textContent = '0'
            scaleValue.textContent = '1.0'
            rotationValue.textContent = '0°'

            if (imageUpload) imageUpload.value = ''
        })
    }

    function showWrapControls(imageDataUrl) {
        if (wrapControls) wrapControls.classList.remove('hidden')

        if (wrapPreview && imageDataUrl) {
            wrapPreview.innerHTML = `<img src="${imageDataUrl}" alt="Texture preview">`
        }

        const panel = document.querySelector('.customization-panel')
        if (panel) {
            setTimeout(() => {
                panel.scrollTo({ top: panel.scrollHeight, behavior: 'smooth' })
            }, 100)
        }
    }

    window._showWrapControls = showWrapControls
    window._buildCompositeTexture = buildCompositeTexture


    /* =========================
       ADD TEXT TO DECK
    ========================= */
    const deckTextInput = document.getElementById('deckTextInput')
    const fontSizeSlider = document.getElementById('fontSizeSlider')
    const fontSizeValue = document.getElementById('fontSizeValue')
    const textColorInput = document.getElementById('textColorInput')
    const textColorPreview = document.getElementById('textColorPreview')
    const applyTextBtn = document.getElementById('applyTextBtn')
    const removeTextBtn = document.getElementById('removeTextBtn')

    let textTexture = null

    // ----- Composite builder: image background + text overlay -----
    function buildCompositeTexture() {
        const canvas = document.createElement('canvas')
        canvas.width = 1024
        canvas.height = 1024
        const ctx = canvas.getContext('2d')

        if (currentImageDataUrl) {
            // Draw uploaded image as background (fills the whole canvas)
            const img = new Image()
            img.src = currentImageDataUrl
            // Image may already be loaded (cached) — draw synchronously if so
            if (img.complete) {
                ctx.drawImage(img, 0, 0, canvas.width, canvas.height)
                _applyTextOnCanvas(ctx, canvas)
                _commitCanvasToMaterial(canvas)
            } else {
                img.onload = () => {
                    ctx.drawImage(img, 0, 0, canvas.width, canvas.height)
                    _applyTextOnCanvas(ctx, canvas)
                    _commitCanvasToMaterial(canvas)
                }
            }
        } else {
            // No image — fill with current deck colour
            let bgColor = '#8B6F47'
            if (surfaceMaterials.length > 0) {
                bgColor = '#' + surfaceMaterials[0].color.getHexString()
            }
            ctx.fillStyle = bgColor
            ctx.fillRect(0, 0, canvas.width, canvas.height)
            _applyTextOnCanvas(ctx, canvas)
            _commitCanvasToMaterial(canvas)
        }
    }

    function _applyTextOnCanvas(ctx, canvas) {
        if (!currentTextSettings) return
        const { text, fontSize, color } = currentTextSettings
        ctx.font = `bold ${fontSize * 2}px Arial, sans-serif`
        ctx.fillStyle = color
        ctx.textAlign = 'center'
        ctx.textBaseline = 'middle'
        ctx.fillText(text, canvas.width / 2, canvas.height / 2)
    }

    function _commitCanvasToMaterial(canvas) {
        if (textTexture) textTexture.dispose()
        const texture = new THREE.CanvasTexture(canvas)
        texture.wrapS = THREE.ClampToEdgeWrapping
        texture.wrapT = THREE.ClampToEdgeWrapping
        texture.minFilter = THREE.LinearFilter
        texture.magFilter = THREE.LinearFilter
        texture.center.set(0.5, 0.5)
        texture.colorSpace = THREE.SRGBColorSpace

        textTexture = texture
        currentTexture = texture

        // Determine UV strategy
        if (currentTextSettings && !currentImageDataUrl) {
            // Text-only: bottom face only
            surfaceMeshes.forEach(mesh => generateBottomOnlyPlanarUVs(mesh))
        } else {
            // Image (with or without text): full planar UVs
            surfaceMeshes.forEach(mesh => generatePlanarUVs(mesh))
        }

        surfaceMaterials.forEach(mat => {
            if (mat.map) mat.map.dispose()
            mat.map = texture
            mat.needsUpdate = true
        })

        if (window._showWrapControls) {
            window._showWrapControls(canvas.toDataURL())
        }
    }

    // Sync font size display
    if (fontSizeSlider && fontSizeValue) {
        fontSizeSlider.addEventListener('input', () => {
            fontSizeValue.textContent = fontSizeSlider.value
        })
    }

    // Sync text color preview
    if (textColorInput && textColorPreview) {
        textColorInput.addEventListener('input', () => {
            textColorPreview.style.backgroundColor = textColorInput.value
        })
    }

    // Render text to canvas (composited over any uploaded image) and apply as texture
    if (applyTextBtn) {
        applyTextBtn.addEventListener('click', () => {
            const text = deckTextInput ? deckTextInput.value.trim() : ''
            if (!text) return

            const fontSize = fontSizeSlider ? parseInt(fontSizeSlider.value) : 48
            const textColor = textColorInput ? textColorInput.value : '#FFFFFF'

            currentTextSettings = { text, fontSize, color: textColor }
            buildCompositeTexture()
        })
    }

    // Remove text from deck
    if (removeTextBtn) {
        removeTextBtn.addEventListener('click', () => {
            currentTextSettings = null
            if (deckTextInput) deckTextInput.value = ''

            if (currentImageDataUrl) {
                // Image still present — rebuild composite without text
                buildCompositeTexture()
            } else {
                // Nothing left — clear material
                surfaceMaterials.forEach(mat => {
                    if (mat.map) {
                        mat.map.dispose()
                        mat.map = null
                        mat.needsUpdate = true
                    }
                })

                // Restore original UVs
                surfaceMeshes.forEach(mesh => {
                    const origUV = originalUVsMap.get(mesh)
                    if (origUV) {
                        mesh.geometry.setAttribute('uv', new THREE.BufferAttribute(new Float32Array(origUV), 2))
                        mesh.geometry.attributes.uv.needsUpdate = true
                    }
                })

                if (textTexture) {
                    textTexture.dispose()
                    textTexture = null
                }
                currentTexture = null

                if (wrapControls) wrapControls.classList.add('hidden')
            }
        })
    }
})


/* =========================
   GLOBAL CUSTOMIZER FUNCTIONS
========================= */

// Color applies to ALL materials
window.setDeckColor = (hex) => {
    deckMaterials.forEach(mat => mat.color.set(hex))
}

// Effect applies to ALL materials
window.setDeckEffect = (type) => {
    deckMaterials.forEach(mat => {
        if (type === 'matte') {
            mat.roughness = 1
            mat.metalness = 0
        }
        if (type === 'glossy') {
            mat.roughness = 0.2
            mat.metalness = 0.3
        }
    })
}

// Generate planar UVs (top-down projection) so texture maps as one piece
function generatePlanarUVs(mesh) {
    const geometry = mesh.geometry
    const position = geometry.attributes.position
    if (!position) return

    // Compute bounding box of this mesh
    geometry.computeBoundingBox()
    const bbox = geometry.boundingBox
    const size = new THREE.Vector3()
    bbox.getSize(size)

    // Find the two largest axes for projection (skip the thin axis = thickness)
    const axes = [
        { axis: 'x', size: size.x },
        { axis: 'y', size: size.y },
        { axis: 'z', size: size.z }
    ].sort((a, b) => b.size - a.size)

    const uvArray = new Float32Array(position.count * 2)

    for (let i = 0; i < position.count; i++) {
        const px = position.getX(i)
        const py = position.getY(i)
        const pz = position.getZ(i)

        // Map the two largest dimensions to U and V
        let u, v
        if (axes[0].axis === 'x') u = (px - bbox.min.x) / size.x
        else if (axes[0].axis === 'y') u = (py - bbox.min.y) / size.y
        else u = (pz - bbox.min.z) / size.z

        if (axes[1].axis === 'x') v = (px - bbox.min.x) / size.x
        else if (axes[1].axis === 'y') v = (py - bbox.min.y) / size.y
        else v = (pz - bbox.min.z) / size.z

        uvArray[i * 2] = u
        uvArray[i * 2 + 1] = 1 - v
    }

    geometry.setAttribute('uv', new THREE.BufferAttribute(uvArray, 2))
    geometry.attributes.uv.needsUpdate = true
}

// Generate planar UVs for bottom-facing vertices only
// Top-facing vertices get mapped to UV (0,0) corner = solid background
function generateBottomOnlyPlanarUVs(mesh) {
    const geometry = mesh.geometry
    const position = geometry.attributes.position
    if (!position) return

    // Compute normals if not present
    if (!geometry.attributes.normal) {
        geometry.computeVertexNormals()
    }
    const normal = geometry.attributes.normal

    geometry.computeBoundingBox()
    const bbox = geometry.boundingBox
    const size = new THREE.Vector3()
    bbox.getSize(size)

    // Find axes: thin axis = thickness, two largest = projection plane
    const axes = [
        { axis: 'x', size: size.x, index: 0 },
        { axis: 'y', size: size.y, index: 1 },
        { axis: 'z', size: size.z, index: 2 }
    ].sort((a, b) => b.size - a.size)

    const thinAxisIndex = axes[2].index // smallest dimension = thickness

    const uvArray = new Float32Array(position.count * 2)

    for (let i = 0; i < position.count; i++) {
        const nx = normal.getX(i)
        const ny = normal.getY(i)
        const nz = normal.getZ(i)

        // Check if this vertex faces "down" along the thin axis
        const normalComponent = [nx, ny, nz][thinAxisIndex]

        if (normalComponent < -0.1) {
            // Bottom-facing vertex: apply proper UV mapping
            const px = position.getX(i)
            const py = position.getY(i)
            const pz = position.getZ(i)

            let u, v
            if (axes[0].axis === 'x') u = (px - bbox.min.x) / size.x
            else if (axes[0].axis === 'y') u = (py - bbox.min.y) / size.y
            else u = (pz - bbox.min.z) / size.z

            if (axes[1].axis === 'x') v = (px - bbox.min.x) / size.x
            else if (axes[1].axis === 'y') v = (py - bbox.min.y) / size.y
            else v = (pz - bbox.min.z) / size.z

            uvArray[i * 2] = u
            uvArray[i * 2 + 1] = 1 - v
        } else {
            // Top/side-facing vertex: map to corner (solid bg color)
            uvArray[i * 2] = 0
            uvArray[i * 2 + 1] = 0
        }
    }

    geometry.setAttribute('uv', new THREE.BufferAttribute(uvArray, 2))
    geometry.attributes.uv.needsUpdate = true
}

// Texture applies to surface materials only with planar UV projection
// If text is already applied, composites text on top of the new image.
window.setDeckTexture = (file) => {
    if (surfaceMaterials.length === 0) return

    const reader = new FileReader()

    reader.onload = (event) => {
        currentImageDataUrl = event.target.result

        // Use the composite builder (registered in DOMContentLoaded) — always available at this point
        if (window._buildCompositeTexture) {
            window._buildCompositeTexture()
        } else {
            // Fallback: load raw texture without text (should not normally happen)
            const loader = new THREE.TextureLoader()
            loader.load(currentImageDataUrl, (texture) => {
                texture.wrapS = THREE.ClampToEdgeWrapping
                texture.wrapT = THREE.ClampToEdgeWrapping
                texture.minFilter = THREE.LinearFilter
                texture.magFilter = THREE.LinearFilter
                texture.center.set(0.5, 0.5)
                texture.colorSpace = THREE.SRGBColorSpace
                currentTexture = texture
                surfaceMeshes.forEach(mesh => generatePlanarUVs(mesh))
                surfaceMaterials.forEach(mat => {
                    if (mat.map) mat.map.dispose()
                    mat.map = texture
                    mat.needsUpdate = true
                })
                if (window._showWrapControls) window._showWrapControls(currentImageDataUrl)
            }, undefined, (error) => {
                console.error('Error loading texture:', error)
            })
        }
    }

    reader.onerror = (error) => {
        console.error('Error reading file:', error)
    }

    reader.readAsDataURL(file)
}

