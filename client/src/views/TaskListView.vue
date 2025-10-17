<template>
  <div class="container mt-5">
    <div class="row">
      <div class="col-md-8 offset-md-2">
        <div v-if="editingTask">
          <EditForm :task="editingTask" @taskUpdated="handleTaskUpdated" />
          <button @click="cancelEdit" class="btn btn-secondary mt-2">
            Cancelar Edición
          </button>
        </div>
        <TaskForm v-else @taskCreated="fetchTasks" />

        <h2 class="mt-4">Lista de Tareas</h2>
        <span class="me-3" v-if="userName">Hola, {{ userName }}</span>

        <button @click="logout" class="btn btn-secondary mb-3">Cerrar Sesión</button>
        <div v-if="message.text" class="col-md-8 offset-md-2 alert mt-3" :class="`alert-${message.type}`" role="alert">
          {{ message.text }}
        </div>
        <ul v-if="tasks.length" class="list-group">
          <li v-for="task in tasks" :key="task.id"
            class="list-group-item d-flex justify-content-between align-items-center">
            <span :class="{ 'completed-task': task.completed }">{{ task.title }}</span>
            <div>
              <button @click="toggleTaskCompletion(task)" class="btn btn-success btn-sm me-2">
                {{ task.completed ? 'Descompletar' : 'Completar' }}
              </button>
              <button @click="editTask(task)" class="btn btn-warning btn-sm me-2">
                Editar
              </button>
              <button @click="deleteTask(task.id)" class="btn btn-danger btn-sm">
                Eliminar
              </button>
            </div>
          </li>
        </ul>
        <div v-else class="alert alert-info">
          No hay tareas para mostrar.
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import TaskForm from '../components/TaskForm.vue';
import EditForm from '../components/EditForm.vue';
import { useRouter } from 'vue-router';

const tasks = ref([]);
const editingTask = ref(null);
const router = useRouter(); // <-- Instancia del router
const userName = ref('');
const message = ref({ text: null, type: null });

const fetchTasks = async () => {
  try {
    const response = await axios.get('/api/tasks');
    tasks.value = response.data.tasks;
  } catch (error) {
    // Manejo del error de carga inicial (ej. cuando el usuario no está logueado)
    console.error("Hubo un error al obtener las tareas:", error);
  }
};

const showMessage = (text, type = 'success') => { // <-- Ahora acepta un tipo
  message.value.text = text;
  message.value.type = type;
  setTimeout(() => {
    message.value.text = null;
    message.value.type = null;
  }, 3000);
};

const deleteTask = async (taskId) => {
  if (confirm('¿Estás seguro de que quieres eliminar esta tarea?')) {
    try {
      await axios.delete(`/api/tasks/${taskId}`);
      showMessage('Tarea eliminada exitosamente.', 'success');
      fetchTasks(); // <-- Vuelve a cargar las tareas
    } catch (error) {
      showMessage('No se pudo eliminar la tarea.', 'danger');
    }
  }
};

const toggleTaskCompletion = async (task) => {
  const confirmationMessage = task.completed
    ? '¿Estás seguro de que quieres marcar esta tarea como pendiente?'
    : '¿Estás seguro de que quieres completar esta tarea?';

  if (confirm(confirmationMessage)) {
    try {
      const updatedTask = { ...task, completed: !task.completed };
      await axios.put(`/api/tasks/${task.id}`, updatedTask);
      showMessage('Tarea actualizada exitosamente.', 'success');
      fetchTasks(); // <-- Vuelve a cargar las tareas
    } catch (error) {
      showMessage('No se pudo actualizar la tarea.', 'danger');
    }
  }
};

const editTask = (task) => {
  editingTask.value = { ...task };
}

const handleTaskUpdated = () => {
  editingTask.value = null;
  showMessage('Tarea actualizada exitosamente.');
  fetchTasks();
};

const cancelEdit = () => {
  if (confirm('¿Estás seguro de que quieres cancelar la edición? Los cambios no guardados se perderán.')) {
    editingTask.value = null;
  }
};

onMounted(() => {
  fetchTasks();
  userName.value = localStorage.getItem('user_name'); // <-- Obtiene el nombre del usuario
});

const logout = () => {
  localStorage.removeItem('access_token');
  axios.defaults.headers.common['Authorization'] = null;
  router.push({ name: 'auth' });
};
</script>

<style scoped>
/* Puedes añadir estilos específicos para este componente aquí si lo deseas */
.completed-task {
  text-decoration: line-through;
  color: #888;
}
</style>