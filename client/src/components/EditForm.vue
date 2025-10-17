<template>
  <div class="card mt-3 mb-4">
    <div class="card-header">
      Editar Tarea
    </div>
    <div class="card-body">
      <form @submit.prevent="updateTask">
        <div class="input-group">
          <input type="text" v-model="form.title" class="form-control" placeholder="Edita el título de la tarea" required>
          <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, defineProps, defineEmits, watch } from 'vue';
import axios from 'axios';

const props = defineProps({
  task: Object,
});

const emit = defineEmits(['taskUpdated']);

const form = ref({
  title: '',
  completed: false,
});

watch(() => props.task, (newTask) => {
  if (newTask) {
    form.value.title = newTask.title;
    form.value.completed = newTask.completed;
  }
}, { immediate: true });

const updateTask = async () => {
  try {
    await axios.put(`/api/tasks/${props.task.id}`, form.value);
    emit('taskUpdated');
  } catch (error) {
    console.error("Hubo un error al actualizar la tarea:", error);
  }
};
</script>