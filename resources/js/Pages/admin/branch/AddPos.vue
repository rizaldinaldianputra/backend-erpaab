<script setup>
import axios from "axios";
import { onMounted, ref } from "vue";
import { bool, object } from "vue-types";
import { notify } from "notiwind";
import VDialog from '@/components/VDialog/index.vue';
import VButton from '@/components/VButton/index.vue';
import VInput from '@/components/VInput/index.vue';

const props = defineProps({
    openDialog: bool(),
    updateAction: bool().def(false),
    data: object().def({}),
});

const emit = defineEmits(['close', 'successSubmit']);

const isLoading = ref(false);
const formError = ref({});
const form = ref({});

onMounted(() => {
    if (props.updateAction) {
        openForm();
    }
});

const getBranchIdFromUrl = () => {
    const url = window.location.href;
    return url.split("/").pop(); // Ambil segmen terakhir dari URL sebagai branch_id
};

const openForm = () => {
    if (props.updateAction) {
        form.value = { ...props.data };
    } else {
        form.value = {
            name: "",
            longitude: "",
            latitude: "",
            place_name: "",
            branch_id: getBranchIdFromUrl(), // Set branch_id dari URL
        };
    }
};

const closeForm = () => {
    form.value = {};
    formError.value = {};
};

const submit = async () => {
    props.updateAction ? updateData() : createData();
};

const updateData = async () => {
    isLoading.value = true;
    form.value.branch_id = getBranchIdFromUrl(); // Pastikan branch_id dikirim

    axios.post(route('pos.updateData', { id: form.value.id }), form.value)
        .then((res) => {
            emit('close');
            emit('successSubmit');
            notify({ type: "success", group: "top", text: res.data.message }, 2500);
        })
        .catch((err) => {
            handleValidationError(err);
        })
        .finally(() => isLoading.value = false);
};

const createData = async () => {
    isLoading.value = true;
    form.value.branch_id = getBranchIdFromUrl(); // Pastikan branch_id dikirim

    axios.post(route('pos.addData'), form.value)
        .then((res) => {
            emit('close');
            emit('successSubmit');
            notify({ type: "success", group: "top", text: res.data.message }, 2500);
        })
        .catch((err) => {
            handleValidationError(err);
        })
        .finally(() => isLoading.value = false);
};

const handleValidationError = (err) => {
    if (err.response?.data?.error) {
        formError.value = err.response.data.error; // Jika error dari Laravel
    }

    const errorMessage = err.response?.data?.message || "Terjadi kesalahan, coba lagi.";
    notify({ type: "error", group: "top", text: errorMessage }, 2500);
};

</script>

<template>
    <VDialog :showModal="openDialog"
        :title="updateAction ? 'Update Pos' : 'Tambah Pos'"
        @opened="openForm"
        @closed="closeForm"
        size="xl">

        <template v-slot:close>
            <button class="text-slate-400 hover:text-slate-500" @click="$emit('close')">
                <div class="sr-only">Close</div>
                <svg class="w-4 h-4 fill-current">
                    <path d="M7.95 6.536l4.242-4.243a1 1 0 111.415 1.414L9.364 7.95l4.243 4.242a1 1 0 11-1.415 1.415L7.95 9.364l-4.243 4.243a1 1 0 01-1.414-1.415L6.536 7.95 2.293 3.707a1 1 0 011.414-1.414L7.95 6.536z" />
                </svg>
            </button>
        </template>

        <template v-slot:content>
            <div class="grid grid-cols-2 gap-3">
                <VInput placeholder="Nama Pos" label="Nama Pos" required v-model="form.name"
                    :errorMessage="formError.name" @update:modelValue="formError.name = ''" />
                <VInput placeholder="Nama Lokasi" label="Nama Lokasi" required v-model="form.place_name"
                    :errorMessage="formError.place_name" @update:modelValue="formError.place_name = ''" />
                <VInput placeholder="Longitude" label="Longitude" required v-model="form.longitude"
                    :errorMessage="formError.longitude" @update:modelValue="formError.longitude = ''" />
                <VInput placeholder="Latitude" label="Latitude" required v-model="form.latitude"
                    :errorMessage="formError.latitude" @update:modelValue="formError.latitude = ''" />
                    <VInput placeholder="Radius" label="Radius" required v-model="form.radius"
                    :errorMessage="formError.radius" @update:modelValue="formError.radius = ''" />
            </div>
        </template>

        <template v-slot:footer>
            <div class="flex flex-wrap justify-end space-x-2">
                <VButton label="Batal" type="default" @click="$emit('close')" />
                <VButton :is-loading="isLoading" :label="updateAction ? 'Update' : 'Simpan'" type="primary"
                    @click="submit" />
            </div>
        </template>
    </VDialog>
</template>
