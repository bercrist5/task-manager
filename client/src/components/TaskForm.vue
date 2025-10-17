<template>
    <div class="card mt-4">
        <div class="card-header">
            Crear nueva tarea
        </div>
        <div class="card-body">
            <form @submit.prevent="createTask">
                <div class="mb-3">
                    <label for="title" class="form-label">Título</label>
                    <input type="text" class="form-control" id="title" v-model="form.title" required>
                </div>
                <button type="submit" class="btn btn-primary">Crear</button>
            </form>
        </div>
    </div>
</template>

<script setup>
import { reactive, defineEmits } from 'vue';
import axios from 'axios';

const form = reactive({
    title: ''
});

const emits = defineEmits(['taskCreated']);

const createTask = async () => {
    try {
        const response = await axios.post('/api/tasks', form);
        form.title = '';
        emits('taskCreated', response.data.task);
    } catch (error) {
        console.error("Hubo un error al crear la tarea:", error);
    }
};
</script>

<style scoped></style>