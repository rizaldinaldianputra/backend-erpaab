<script setup>
import axios from "axios";
import dayjs from "dayjs";
import { onMounted, ref } from "vue";
import { bool, object, any } from "vue-types";
import { notify } from "notiwind";
import VDialog from '@/components/VDialog/index.vue';
import VButton from '@/components/VButton/index.vue';
import VSelect from '@/components/VSelect/index.vue';
import VInput from '@/components/VInput/index.vue';

const props = defineProps({
    openDialog: bool(),
    updateAction: bool().def(false),
    data: object().def([]),
    branch: any(),
});

const emit = defineEmits(['close', 'successSubmit']);

const isLoading = ref(false);
const formError = ref({});
const form = ref({});

const jenisProject = ref(['Project', 'Office']);

const openForm = () => {
    if (props.updateAction) {
        form.value = { ...form.value, ...props.data };
        form.value.date = [new Date(props.data.tanggal), new Date(props.data.tanggal_akhir)];
    } else {
        form.value = {};
        form.value.branch_id = props.branch;
    }
};

const closeForm = () => {
    form.value = {};
    formError.value = {};
};

const submit = () => {
    props.updateAction ? updateData() : createData();
};

const updateData = async () => {
    form.value.timezone = 'Asia/Jakarta';
    form.value.npwp_list_id = '1';
    isLoading.value = true;
    axios.put(route('settings.company.branch.update', { 'id': props.data.id }), form.value)
        .then((res) => {
            emit('close');
            emit('successSubmit');
            notify({ type: "success", group: "top", text: res.data.meta.message }, 2500);
        }).catch((err) => {
            const result = err.response.data;
            if (result.errors) {
                formError.value = {};
                Object.keys(result.errors).forEach((key) => {
                    formError.value[key] = result.errors[key].toString();
                });
            }
            notify({ type: "error", group: "top", text: result.message }, 2500);
        }).finally(() => isLoading.value = false);
};

const createData = async () => {
    form.value.timezone = 'Asia/Jakarta';
    form.value.npwp_list_id = '1';
    isLoading.value = true;
    axios.post(route('settings.company.branch.create'), form.value)
        .then((res) => {
            emit('close');
            emit('successSubmit');
            notify({ type: "success", group: "top", text: res.data.meta.message }, 2500);
        }).catch((err) => {
            const result = err.response.data;
            if (result.errors) {
                formError.value = {};
                Object.keys(result.errors).forEach((key) => {
                    formError.value[key] = result.errors[key].toString();
                });
            }
            notify({ type: "error", group: "top", text: result.message }, 2500);
        }).finally(() => isLoading.value = false);
};
</script>

<template>
  <VDialog :showModal="openDialog" :title="updateAction ? 'Update Project' : 'Create New Project'"
    @opened="openForm" @closed="closeForm" size="xl">
    <template #close>
      <button class="text-slate-400 hover:text-slate-500" @click="$emit('close')">
        <svg class="w-4 h-4 fill-current">
          <path d="M7.95 6.536l4.242-4.243a1 1 0 111.415 1.414L9.364 7.95l4.243 4.242a1 1 0 11-1.415 1.415L7.95 9.364l-4.243 4.243a1 1 0 01-1.414-1.415L6.536 7.95 2.293 3.707a1 1 0 011.414-1.414L7.95 6.536z" />
        </svg>
      </button>
    </template>
    <template #content>
      <div class="grid grid-cols-2 gap-3">
        <VInput placeholder="Insert Name" label="Name Project" :required="true" v-model="form.name"
          :errorMessage="formError.name" @update:modelValue="formError.name = ''" />

        <VSelect placeholder="Jenis Project" :required="true" v-model="form.type" :options="jenisProject"
          label="Jenis Project" :errorMessage="formError.type" />

        <VInput placeholder="+62xxxxx" label="No Hp" :required="true" v-model="form.nohp"
          :errorMessage="formError.nohp" @update:modelValue="formError.nohp = ''" />

        <VSelect placeholder="Insert Status" :required="true" v-model="form.status"
          :options="['Aktif', 'Tidak Aktif']" label="Status" :errorMessage="formError.status" />

        <VInput placeholder="Alamat" label="Insert Alamat" :required="true" v-model="form.address"
          :errorMessage="formError.address" @update:modelValue="formError.address = ''" />

        <VInput placeholder="City" label="Insert City" :required="true" v-model="form.city"
          :errorMessage="formError.city" @update:modelValue="formError.city = ''" />

        <VInput placeholder="State" label="Insert State" :required="true" v-model="form.state"
          :errorMessage="formError.state" @update:modelValue="formError.state = ''" />

        <VInput placeholder="Zip Code" label="Zip Code" :required="true" v-model="form.zip_code"
          :errorMessage="formError.zip_code" @update:modelValue="formError.zip_code = ''" />

        <VInput placeholder="Latitude" label="Latitude" :required="true" v-model="form.latitude"
          :errorMessage="formError.latitude" @update:modelValue="formError.latitude = ''" />

        <VInput placeholder="Longitude" label="Longitude" :required="true" v-model="form.longitude"
          :errorMessage="formError.longitude" @update:modelValue="formError.longitude = ''" />
      </div>
    </template>
    <template #footer>
      <div class="flex justify-end gap-2">
        <VButton variant="secondary" @click="$emit('close')">Cancel</VButton>
        <VButton variant="primary" :disabled="isLoading" :loading="isLoading" @click="submit">
          {{ updateAction ? 'Update' : 'Submit' }}
        </VButton>
      </div>
    </template>
  </VDialog>
</template>
