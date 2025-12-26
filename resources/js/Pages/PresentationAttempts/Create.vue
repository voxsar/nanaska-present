<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import TextArea from "@/Components/TextInput.vue";
import { Head, useForm, Link } from "@inertiajs/vue3";
import { ref } from "vue";

const props = defineProps({
  presentation: Object,
});

const form = useForm({
  video: null,
  audio: null,
});

const videoInput = ref(null);
const audioInput = ref(null);

// Recording state (webcam/mic)
const isRecordingVideo = ref(false);
const isRecordingAudio = ref(false);
const mediaRecorder = ref(null);
const recordedChunks = ref([]);
const videoPreview = ref(null);
const audioPreview = ref(null);
const recordedVideoUrl = ref(null);
const recordedAudioUrl = ref(null);

const handleVideoChange = (event) => {
  form.video = event.target.files[0];
  if (form.video) recordedVideoUrl.value = URL.createObjectURL(form.video);
};

const handleAudioChange = (event) => {
  form.audio = event.target.files[0];
  if (form.audio) recordedAudioUrl.value = URL.createObjectURL(form.audio);
};

const startVideoRecording = async () => {
  try {
    const stream = await navigator.mediaDevices.getUserMedia({
      video: true,
      audio: true,
    });
    videoPreview.value.srcObject = stream;
    await videoPreview.value.play();

    recordedChunks.value = [];
    const recorder = new MediaRecorder(stream, { mimeType: "video/webm" });
    recorder.ondataavailable = (e) => {
      if (e.data.size > 0) recordedChunks.value.push(e.data);
    };
    recorder.onstop = () => {
      const blob = new Blob(recordedChunks.value, { type: "video/webm" });
      form.video = new File([blob], "attempt-video.webm", { type: "video/webm" });
      recordedVideoUrl.value = URL.createObjectURL(blob);
      stream.getTracks().forEach((t) => t.stop());
    };
    mediaRecorder.value = recorder;
    recorder.start();
    isRecordingVideo.value = true;
  } catch (err) {
    alert("Camera/mic permission needed for recording.");
    console.error(err);
  }
};

const stopVideoRecording = () => {
  if (mediaRecorder.value && isRecordingVideo.value) {
    mediaRecorder.value.stop();
    isRecordingVideo.value = false;
  }
};

const startAudioRecording = async () => {
  try {
    const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
    recordedChunks.value = [];
    const recorder = new MediaRecorder(stream, { mimeType: "audio/webm" });
    recorder.ondataavailable = (e) => {
      if (e.data.size > 0) recordedChunks.value.push(e.data);
    };
    recorder.onstop = () => {
      const blob = new Blob(recordedChunks.value, { type: "audio/webm" });
      form.audio = new File([blob], "attempt-audio.webm", { type: "audio/webm" });
      recordedAudioUrl.value = URL.createObjectURL(blob);
      stream.getTracks().forEach((t) => t.stop());
    };
    mediaRecorder.value = recorder;
    recorder.start();
    isRecordingAudio.value = true;
  } catch (err) {
    alert("Microphone permission needed for recording.");
    console.error(err);
  }
};

const stopAudioRecording = () => {
  if (mediaRecorder.value && isRecordingAudio.value) {
    mediaRecorder.value.stop();
    isRecordingAudio.value = false;
  }
};

const submit = () => {
  form.post(route("presentation-attempts.store", props.presentation.id), {
    forceFormData: true,
  });
};
</script>

<template>
  <Head :title="`New Attempt - ${presentation.title}`" />
  <AuthenticatedLayout>
    <template #header>
      <div class="flex items-center justify-between">
        <div class="flex items-center">
          <Link
            :href="route('presentations.show', presentation.id)"
            class="text-gray-500 hover:text-gray-700 mr-4"
          >
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M10 19l-7-7m0 0l7-7m-7 7h18"
              />
            </svg>
          </Link>
          <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            New Attempt: {{ presentation.title }}
          </h2>
        </div>
      </div>
    </template>

    <div class="py-12">
      <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6">
            <div class="space-y-6">
              <div class="rounded-md bg-blue-50 p-4 text-sm text-blue-800">
                Record or upload your video and optional audio, then click "Save Attempt".
              </div>
              <div>
                <InputLabel for="video" value="Upload Video (or record)" />
                <input
                  id="video"
                  type="file"
                  accept="video/*"
                  class="mt-1 block w-full"
                  ref="videoInput"
                  @change="handleVideoChange"
                />
                <div class="mt-4">
                  <video
                    ref="videoPreview"
                    controls
                    class="w-full rounded"
                    v-if="recordedVideoUrl"
                    :src="recordedVideoUrl"
                  ></video>
                  <video ref="videoPreview" class="w-full rounded" v-else muted></video>
                </div>
                <div class="mt-2 flex gap-2">
                  <PrimaryButton v-if="!isRecordingVideo" @click="startVideoRecording"
                    >Record Video</PrimaryButton
                  >
                  <PrimaryButton v-else @click="stopVideoRecording"
                    >Stop Recording</PrimaryButton
                  >
                </div>
                <InputError :message="form.errors.video" class="mt-2" />
              </div>

              <div>
                <InputLabel for="audio" value="Upload Audio (optional)" />
                <input
                  id="audio"
                  type="file"
                  accept="audio/*"
                  class="mt-1 block w-full"
                  ref="audioInput"
                  @change="handleAudioChange"
                />
                <div class="mt-4" v-if="recordedAudioUrl">
                  <audio
                    ref="audioPreview"
                    controls
                    :src="recordedAudioUrl"
                    class="w-full"
                  ></audio>
                </div>
                <div class="mt-2 flex gap-2">
                  <PrimaryButton v-if="!isRecordingAudio" @click="startAudioRecording"
                    >Record Audio</PrimaryButton
                  >
                  <PrimaryButton v-else @click="stopAudioRecording"
                    >Stop Recording</PrimaryButton
                  >
                </div>
                <InputError :message="form.errors.audio" class="mt-2" />
              </div>

              <!-- Transcript and visual analysis hidden from user -->

              <div class="flex justify-end">
                <PrimaryButton
                  :disabled="form.processing || (!form.video && !recordedVideoUrl)"
                  @click="submit"
                  >Save Attempt</PrimaryButton
                >
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
