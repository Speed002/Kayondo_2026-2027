<script setup>
/*
 * Crop a client photo with Cropper.js (v2) before it is uploaded.
 * The frame is locked to 3:4, the same shape as the 30 x 40 mm passport box
 * on the English and Luganda agreements, and the result is saved at 600 x 800.
 */
import { ref, watch, nextTick, onBeforeUnmount } from 'vue'
import { Dialog, DialogPanel, DialogTitle } from '@headlessui/vue'
import Cropper from 'cropperjs'
import {
    ArrowPathIcon, ArrowUturnLeftIcon, MagnifyingGlassMinusIcon, MagnifyingGlassPlusIcon, XMarkIcon, CheckIcon,
} from '@heroicons/vue/24/outline'

const props = defineProps({
    file: { type: Object, default: null }, // the File the user picked; null = closed
    saving: { type: Boolean, default: false },
})
const emit = defineEmits(['close', 'cropped'])

const OUTPUT = { width: 600, height: 800 } // 3:4 passport shape

const TEMPLATE = `
<cropper-canvas background>
  <cropper-image rotatable scalable translatable></cropper-image>
  <cropper-shade hidden></cropper-shade>
  <cropper-handle action="move" plain></cropper-handle>
  <cropper-selection id="passport-selection" aspect-ratio="0.75" initial-coverage="0.85" movable resizable outlined>
    <cropper-grid role="grid" bordered covered></cropper-grid>
    <cropper-crosshair centered></cropper-crosshair>
    <cropper-handle action="move" theme-color="rgba(255,255,255,0.25)"></cropper-handle>
    <cropper-handle action="ne-resize"></cropper-handle>
    <cropper-handle action="nw-resize"></cropper-handle>
    <cropper-handle action="se-resize"></cropper-handle>
    <cropper-handle action="sw-resize"></cropper-handle>
  </cropper-selection>
</cropper-canvas>`

const stage = ref(null)
const previewBox = ref(null)
const error = ref('')
const ready = ref(false)
let cropper = null
let objectUrl = null

const cleanup = () => {
    cropper?.destroy?.()
    cropper = null
    if (stage.value) stage.value.innerHTML = ''
    if (previewBox.value) previewBox.value.innerHTML = ''
    if (objectUrl) URL.revokeObjectURL(objectUrl)
    objectUrl = null
}

watch(() => props.file, async (file) => {
    cleanup()
    ready.value = false
    error.value = ''
    if (!file) return
    await nextTick()
    objectUrl = URL.createObjectURL(file)
    const img = new Image()
    img.src = objectUrl
    img.alt = 'Photo to crop'
    stage.value.appendChild(img)
    cropper = new Cropper(img, { container: stage.value, template: TEMPLATE })
    const image = cropper.getCropperImage()
    await image.$ready()
    image.$center('contain')
    fitSelection()
    // Live preview of exactly what will be printed in the passport box.
    const viewer = document.createElement('cropper-viewer')
    viewer.setAttribute('selection', '#passport-selection')
    viewer.style.cssText = 'display:block;width:100%;height:100%'
    previewBox.value?.appendChild(viewer)
    ready.value = true
})

onBeforeUnmount(cleanup)

// Place the 3:4 frame inside the photo (90% of the largest frame that fits), centred.
const fitSelection = () => {
    const canvas = cropper?.getCropperCanvas()
    const selection = cropper?.getCropperSelection()
    if (!canvas || !selection) return
    const c = canvas.getBoundingClientRect()
    const i = cropper.getCropperImage().getBoundingClientRect()
    const left = Math.max(i.left, c.left) - c.left
    const top = Math.max(i.top, c.top) - c.top
    const w = Math.min(i.right, c.right) - c.left - left
    const h = Math.min(i.bottom, c.bottom) - c.top - top
    const height = Math.min(h, w / 0.75) * 0.9
    const width = height * 0.75
    selection.$change(left + (w - width) / 2, top + (h - height) / 2, width, height)
}

const image = () => cropper?.getCropperImage()
const zoom = (step) => image()?.$zoom(step)
const rotate = () => image()?.$rotate('90deg')
const reset = () => {
    image()?.$resetTransform().$center('contain')
    fitSelection()
}

const useCrop = async () => {
    try {
        const crop = await cropper.getCropperSelection().$toCanvas(OUTPUT)
        // White background, so any empty area prints white instead of black.
        const out = document.createElement('canvas')
        out.width = OUTPUT.width
        out.height = OUTPUT.height
        const ctx = out.getContext('2d')
        ctx.fillStyle = '#ffffff'
        ctx.fillRect(0, 0, out.width, out.height)
        ctx.drawImage(crop, 0, 0, out.width, out.height)
        out.toBlob((blob) => {
            if (!blob) { error.value = 'Could not read this image. Try another photo.'; return }
            emit('cropped', new File([blob], 'client-photo.jpg', { type: 'image/jpeg' }))
        }, 'image/jpeg', 0.9)
    } catch (e) {
        error.value = 'Could not crop this image. Try another photo.'
    }
}
</script>

<template>
    <Dialog :open="!!file" class="relative z-50" @close="!saving && emit('close')">
        <div class="fixed inset-0 bg-brand-950/80 backdrop-blur-sm" aria-hidden="true" />
        <div class="fixed inset-0 overflow-y-auto">
            <div class="flex min-h-full items-center justify-center p-4">
                <DialogPanel class="w-full max-w-3xl overflow-hidden rounded-2xl border border-white/10 bg-light-blue shadow-2xl">
                    <div class="flex items-start justify-between gap-4 px-6 pt-5">
                        <div>
                            <DialogTitle class="text-lg font-semibold text-white">Crop passport photo</DialogTitle>
                            <p class="mt-0.5 text-sm text-gray-400">Drag the photo or the frame, and zoom with the mouse wheel or the buttons. Keep the face centred, from the shoulders up.</p>
                        </div>
                        <button type="button" class="rounded-lg p-1.5 text-gray-400 hover:bg-white/5 hover:text-white" :disabled="saving" title="Close" @click="emit('close')">
                            <XMarkIcon class="h-5 w-5" />
                        </button>
                    </div>

                    <div class="grid gap-5 px-6 py-5 md:grid-cols-[1fr_160px]">
                        <div ref="stage" class="crop-stage h-[55vh] max-h-[460px] min-h-[280px] overflow-hidden rounded-xl bg-brand-950" />

                        <div class="flex flex-row items-start gap-4 md:flex-col">
                            <div>
                                <p class="mb-2 text-xs font-medium uppercase tracking-wider text-gray-500">On the document</p>
                                <div class="w-[120px] overflow-hidden rounded border-4 border-white bg-white shadow-lg" style="aspect-ratio: 3 / 4">
                                    <div ref="previewBox" class="h-full w-full" />
                                </div>
                                <p class="mt-1 text-[11px] text-gray-500">30 × 40 mm</p>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <button type="button" class="btn-secondary !px-3" title="Zoom in" @click="zoom(0.1)"><MagnifyingGlassPlusIcon class="h-5 w-5" /></button>
                                <button type="button" class="btn-secondary !px-3" title="Zoom out" @click="zoom(-0.1)"><MagnifyingGlassMinusIcon class="h-5 w-5" /></button>
                                <button type="button" class="btn-secondary !px-3" title="Rotate" @click="rotate"><ArrowPathIcon class="h-5 w-5" /></button>
                                <button type="button" class="btn-secondary !px-3" title="Start again" @click="reset"><ArrowUturnLeftIcon class="h-5 w-5" /></button>
                            </div>
                        </div>
                    </div>

                    <p v-if="error" class="px-6 pb-2 text-sm text-rose-300">{{ error }}</p>

                    <div class="flex flex-col-reverse gap-2 border-t border-white/10 bg-black/10 px-6 py-4 sm:flex-row sm:justify-end">
                        <button type="button" class="btn-secondary" :disabled="saving" @click="emit('close')">Cancel</button>
                        <button type="button" class="btn-success" :disabled="saving" @click="useCrop">
                            <CheckIcon class="h-4 w-4" />{{ saving ? 'Saving…' : 'Save photo' }}
                        </button>
                    </div>
                </DialogPanel>
            </div>
        </div>
    </Dialog>
</template>

<style scoped>
.crop-stage :deep(cropper-canvas) {
    width: 100%;
    height: 100%;
}
</style>
