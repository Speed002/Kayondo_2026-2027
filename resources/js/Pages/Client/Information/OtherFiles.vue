<script setup>
import { router, usePage, Link } from '@inertiajs/vue3';
import { reactive, ref, computed } from 'vue'
import { createUpload } from '@mux/upchunk'
import { ArrowUpOnSquareIcon, FolderIcon, DocumentIcon, ArrowDownTrayIcon } from '@heroicons/vue/24/outline';
import { date } from '@/utils/format';
const props = defineProps({
    files:Object,
    client:Object
})
// console.log(props.client)
const file = ref(null)

const initialState = {
    file: null,
    uploader: null,
    progress: 0,
    uploading: false,
    error: null,
}
const selectedFileName = ref('Select file to upload')

const chooseFile = () => {
    file.value.click()
}

const onFileSelected = (e) => {
    if (e.target.files.length) {
        selectedFileName.value = e.target.files[0].name
    }
    // console.log(selectedFileName.value)
}

const state = reactive({
    ...initialState,
    formattedProgress: computed(() => Math.round(state.progress)),
    reset: () => {
        Object.assign(state, initialState)
    }
})

const cancel = () => {
    state.uploader.abort()
}

const UploadFile = () => {
    // console.log(123);
    state.file = file.value.files[0]
    // console.log(state.file)
    if (!state.file) {
        return
    }
    state.uploader = createUpload({
        endpoint: route('files.store', props.client),
        headers: {
            'X-CSRF-TOKEN': usePage().props.csrf_token
        },
        method: 'post',
        file: state.file,
        chunkSize: 10 * 1024 // in KB, i.e. 10 MB per chunk
    })
    // console.log(123)
    state.uploader.on('attempt', () => {
        state.error = null
        state.uploading = true
    })

    state.uploader.on('progress', (p) => {
        state.progress = p.detail
    })

    state.uploader.on('success', () => {
        state.reset()
        // Reset the hidden file input
        file.value.value = ''
        // Reset the displayed filename
        selectedFileName.value = 'Select file to upload'
        router.reload({
            only: ['files'],
            preserveScroll: true
        })
    })
    state.uploader.on('error', (error) => {
        state.error = error.detail.message
    })
}

</script>
<template>
    <section class="card">
        <div class="card-header">
            <h3 class="card-title flex items-center gap-2"><FolderIcon class="h-5 w-5 text-sky-400" />Client files</h3>
            <span class="badge-gray">{{ files.length }} file{{ files.length === 1 ? '' : 's' }}</span>
        </div>
        <div class="space-y-5 p-5">
            <form class="rounded-xl border-2 border-dashed border-white/10 p-5 transition hover:border-sky-500/40" @submit.prevent="UploadFile">
                <input ref="file" type="file" class="hidden" @change="onFileSelected">
                <div class="flex flex-col items-center gap-3 text-center sm:flex-row sm:text-left">
                    <div class="rounded-xl bg-sky-500/15 p-3 text-sky-300"><ArrowUpOnSquareIcon class="h-6 w-6" /></div>
                    <button type="button" class="min-w-0 flex-1 text-left" @click="chooseFile">
                        <p class="truncate text-sm font-medium text-white">{{ selectedFileName }}</p>
                        <p class="text-xs text-gray-400">IDs, receipts, photos of the vehicle – any file type</p>
                    </button>
                    <button type="button" class="btn-secondary" @click="chooseFile">Browse</button>
                    <button type="submit" class="btn-primary" :disabled="state.uploading">Upload</button>
                </div>
                <div v-if="state.uploading" class="mt-4 space-y-2">
                    <div class="h-2 overflow-hidden rounded-full bg-white/10">
                        <div class="h-full rounded-full bg-sky-500 transition-all duration-200" :style="{ width: state.progress + '%' }"></div>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <div class="flex gap-3">
                            <button v-if="!state.uploader.paused" type="button" class="text-sky-300" @click="state.uploader.pause()">Pause</button>
                            <button v-else type="button" class="text-sky-300" @click="state.uploader.resume()">Resume</button>
                            <button type="button" class="text-rose-300" @click="cancel">Cancel</button>
                        </div>
                        <span class="text-gray-300">{{ state.formattedProgress }}%</span>
                    </div>
                </div>
                <p v-if="state.error" class="form-error">{{ state.error }}</p>
            </form>

            <ul v-if="files.length" class="divide-y divide-white/5 overflow-hidden rounded-xl border border-white/5">
                <li v-for="item in files" :key="item.id" class="flex items-center gap-3 px-4 py-3">
                    <DocumentIcon class="h-5 w-5 shrink-0 text-gray-400" />
                    <span class="min-w-0 flex-1 truncate text-sm text-gray-200" :title="item.file_path">{{ item.file_path.split('/').pop() }}</span>
                    <span class="hidden text-xs text-gray-500 sm:block">{{ date(item.created_at) }}</span>
                    <a :href="route('files.download', item.id)" class="inline-flex items-center gap-1 rounded-lg px-2 py-1 text-xs font-medium text-sky-300 hover:bg-sky-500/10"><ArrowDownTrayIcon class="h-4 w-4" />Download</a>
                </li>
            </ul>
            <p v-else class="text-center text-sm text-gray-500">No files uploaded yet.</p>
        </div>
    </section>
</template>
