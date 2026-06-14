import * as THREE from 'three'
import { OrbitControls } from 'three/examples/jsm/controls/OrbitControls.js'
import { GLTFLoader } from 'three/examples/jsm/loaders/GLTFLoader.js'

let deckMesh = null
let deckMaterials = []
let surfaceMeshes = []          // meshes that receive texture
let currentTexture = null
let currentImageDataUrl = null  // uploaded image data URL
let currentTextSettings = null  // { text, fontSize, color }
window._uploadedFile = null     // preserve File object for form submission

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
    loader.load('/models/griptape.glb', (gltf) => {
        deckMesh = gltf.scene

        deckMaterials = []
        surfaceMeshes = []
        deckMesh.traverse((child) => {
            if (child.isMesh) {
                child.material = child.material.clone()
                deckMaterials.push(child.material)
                surfaceMeshes.push(child)
            }
        })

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
       COMPOSITE TEXTURE BUILDER
       (image background + text overlay)
    ========================= */
    let textTexture = null

    function buildCompositeTexture() {
        const canvas = document.createElement('canvas')
        canvas.width = 1024
        canvas.height = 1024
        const ctx = canvas.getContext('2d')

        if (currentImageDataUrl) {
            const img = new Image()
            img.src = currentImageDataUrl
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
            // Dark side background: near-black like real grip tape
            ctx.fillStyle = '#1A1A1A'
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

        // Top-only UV: texture shows only on the rough upward-facing side
        surfaceMeshes.forEach(mesh => generateTopOnlyPlanarUVs(mesh))

        deckMaterials.forEach(mat => {
            if (mat.map) mat.map.dispose()
            mat.map = texture
            mat.needsUpdate = true
        })

        if (window._showWrapControls) {
            window._showWrapControls(canvas.toDataURL())
        }
    }

    window._buildCompositeTexture = buildCompositeTexture


    /* =========================
       ADD TEXT TO GRIPTAPE
    ========================= */
    const gripTextInput      = document.getElementById('gripTextInput')
    const gripFontSizeSlider = document.getElementById('gripFontSizeSlider')
    const gripFontSizeValue  = document.getElementById('gripFontSizeValue')
    const gripTextColorInput = document.getElementById('gripTextColorInput')
    const gripTextColorPrev  = document.getElementById('gripTextColorPreview')
    const gripApplyTextBtn   = document.getElementById('gripApplyTextBtn')
    const gripRemoveTextBtn  = document.getElementById('gripRemoveTextBtn')

    if (gripFontSizeSlider && gripFontSizeValue) {
        gripFontSizeSlider.addEventListener('input', () => {
            gripFontSizeValue.textContent = gripFontSizeSlider.value
        })
    }

    if (gripTextColorInput && gripTextColorPrev) {
        gripTextColorInput.addEventListener('input', () => {
            gripTextColorPrev.style.backgroundColor = gripTextColorInput.value
        })
    }

    if (gripApplyTextBtn) {
        gripApplyTextBtn.addEventListener('click', () => {
            const text = gripTextInput ? gripTextInput.value.trim() : ''
            if (!text) return
            const fontSize  = gripFontSizeSlider ? parseInt(gripFontSizeSlider.value) : 48
            const textColor = gripTextColorInput ? gripTextColorInput.value : '#FFFFFF'
            currentTextSettings = { text, fontSize, color: textColor }
            buildCompositeTexture()
        })
    }

    if (gripRemoveTextBtn) {
        gripRemoveTextBtn.addEventListener('click', () => {
            currentTextSettings = null
            if (gripTextInput) gripTextInput.value = ''

            if (currentImageDataUrl) {
                buildCompositeTexture()
            } else {
                deckMaterials.forEach(mat => {
                    if (mat.map) { mat.map.dispose(); mat.map = null; mat.needsUpdate = true }
                })
                if (textTexture) { textTexture.dispose(); textTexture = null }
                currentTexture = null
                const wrapControls = document.getElementById('wrapControls')
                if (wrapControls) wrapControls.classList.add('hidden')
            }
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
       IMAGE UPLOAD
    ========================= */
    const imageUpload = document.getElementById('imageUpload')

    if (imageUpload) {
        imageUpload.addEventListener('change', function (e) {
            const file = e.target.files[0]
            if (file && file.type.startsWith('image/')) {
                window._uploadedFile = file  // preserve for form submission
                if (window.setDeckTexture) {
                    window.setDeckTexture(file)
                }
            }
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
        if (file && file.type.startsWith('image/')) {
            if (window.setDeckTexture) {
                window.setDeckTexture(file)
            }
        }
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

        // Update UI value labels
        offsetXValue.textContent = offsetXSlider.value
        offsetYValue.textContent = offsetYSlider.value
        scaleValue.textContent = (parseFloat(scaleSlider.value) / 100).toFixed(1)
        rotationValue.textContent = rotationSlider.value + '°'
    }

    // Slider listeners
    if (offsetXSlider) offsetXSlider.addEventListener('input', updateTextureTransform)
    if (offsetYSlider) offsetYSlider.addEventListener('input', updateTextureTransform)
    if (scaleSlider) scaleSlider.addEventListener('input', updateTextureTransform)
    if (rotationSlider) rotationSlider.addEventListener('input', updateTextureTransform)

    // Toggle repeat/tile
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

    // Reset wrap position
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

    // Remove image
    if (removeImageBtn) {
        removeImageBtn.addEventListener('click', () => {
            window._uploadedFile = null  // clear stored file
            deckMaterials.forEach(mat => {
                if (mat.map) {
                    mat.map.dispose()
                    mat.map = null
                    mat.needsUpdate = true
                }
            })
            currentTexture = null

            // Hide wrap controls
            if (wrapControls) wrapControls.classList.add('hidden')

            // Reset preview
            if (wrapPreview) {
                wrapPreview.innerHTML = `
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                `
            }

            // Reset sliders
            offsetXSlider.value = 0
            offsetYSlider.value = 0
            scaleSlider.value = 100
            rotationSlider.value = 0
            toggleRepeatBtn.setAttribute('data-active', 'false')
            offsetXValue.textContent = '0'
            offsetYValue.textContent = '0'
            scaleValue.textContent = '1.0'
            rotationValue.textContent = '0°'

            // Reset file input
            if (imageUpload) imageUpload.value = ''
        })
    }

    // Show wrap controls helper
    function showWrapControls(imageDataUrl) {
        if (wrapControls) wrapControls.classList.remove('hidden')

        if (wrapPreview && imageDataUrl) {
            wrapPreview.innerHTML = `<img src="${imageDataUrl}" alt="Texture preview">`
        }

        // Scroll panel to show the new controls
        const panel = document.querySelector('.customization-panel')
        if (panel) {
            setTimeout(() => {
                panel.scrollTo({ top: panel.scrollHeight, behavior: 'smooth' })
            }, 100)
        }
    }

    // Expose for setDeckTexture
    window._showWrapControls = showWrapControls
})


/* =========================
   GLOBAL CUSTOMIZER FUNCTIONS
========================= */

window.setDeckColor = (hex) => {
    deckMaterials.forEach(mat => mat.color.set(hex))
}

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

window.setDeckTexture = (file) => {
    if (deckMaterials.length === 0) return

    const reader = new FileReader()

    reader.onload = (event) => {
        currentImageDataUrl = event.target.result

        if (window._buildCompositeTexture) {
            window._buildCompositeTexture()
        } else {
            // Fallback: apply raw texture
            const loader = new THREE.TextureLoader()
            loader.load(currentImageDataUrl, (texture) => {
                texture.wrapS = THREE.ClampToEdgeWrapping
                texture.wrapT = THREE.ClampToEdgeWrapping
                texture.minFilter = THREE.LinearFilter
                texture.magFilter = THREE.LinearFilter
                texture.center.set(0.5, 0.5)
                currentTexture = texture
                surfaceMeshes.forEach(mesh => generatePlanarUVs(mesh))
                deckMaterials.forEach(mat => {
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

    reader.onerror = (error) => { console.error('Error reading file:', error) }
    reader.readAsDataURL(file)
}

// Planar UV projection — maps texture cleanly across the flat grip surface
function generatePlanarUVs(mesh) {
    const geometry = mesh.geometry
    const position = geometry.attributes.position
    if (!position) return

    geometry.computeBoundingBox()
    const bbox = geometry.boundingBox
    const size = new THREE.Vector3()
    bbox.getSize(size)

    // Use the two largest axes (skip the thin axis = thickness)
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

// Maps the texture to the TOP (rough/black) face only.
// Side and bottom vertices are sent to UV corner (0,0) = solid background.
function generateTopOnlyPlanarUVs(mesh) {
    const geometry = mesh.geometry
    const position = geometry.attributes.position
    if (!position) return

    // Ensure normals are available
    if (!geometry.attributes.normal) geometry.computeVertexNormals()
    const normal = geometry.attributes.normal

    geometry.computeBoundingBox()
    const bbox = geometry.boundingBox
    const size = new THREE.Vector3()
    bbox.getSize(size)

    // Find thin axis (thickness) and two large axes (projection plane)
    const axes = [
        { axis: 'x', size: size.x, index: 0 },
        { axis: 'y', size: size.y, index: 1 },
        { axis: 'z', size: size.z, index: 2 }
    ].sort((a, b) => b.size - a.size)

    const thinAxisIndex = axes[2].index // smallest = thickness direction

    const uvArray = new Float32Array(position.count * 2)

    for (let i = 0; i < position.count; i++) {
        const nx = normal.getX(i)
        const ny = normal.getY(i)
        const nz = normal.getZ(i)

        // Vertex faces "up" along the thin axis when component is POSITIVE
        const normalComponent = [nx, ny, nz][thinAxisIndex]

        if (normalComponent > 0.1) {
            // Top-facing: apply proper UV mapping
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

            uvArray[i * 2] = 1 - u   // flip horizontally to un-mirror the text
            uvArray[i * 2 + 1] = 1 - v
        } else {
            // Side / bottom: map to corner — transparent/background in canvas
            uvArray[i * 2] = 0
            uvArray[i * 2 + 1] = 0
        }
    }

    geometry.setAttribute('uv', new THREE.BufferAttribute(uvArray, 2))
    geometry.attributes.uv.needsUpdate = true
}
