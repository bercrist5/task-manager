<template>
  <div class="container mt-5">
    <div class="row">
      <div class="col-md-6 offset-md-3">
        <div class="card">
          <div class="card-header text-center">
            <h3>{{ isLogin ? 'Iniciar Sesión' : 'Registrarse' }}</h3>
          </div>
          <div class="card-body">
            <div v-if="!isLogin">
              <form @submit.prevent="register">
                <div class="mb-3">
                  <label for="name" class="form-label">Nombre</label>
                  <input type="text" class="form-control" id="name" v-model="form.name" required>
                </div>
                <div class="mb-3">
                  <label for="email-reg" class="form-label">Email</label>
                  <input type="email" class="form-control" id="email-reg" v-model="form.email" required>
                </div>
                <div class="mb-3">
                  <label for="password-reg" class="form-label">Contraseña</label>
                  <input type="password" class="form-control" id="password-reg" v-model="form.password" required>
                </div>
                <div v-if="error" class="alert alert-danger">{{ error }}</div>
                <button type="submit" class="btn btn-primary">Registrarse</button>
              </form>
            </div>
            <div v-else>
              <form @submit.prevent="login">
                <div class="mb-3">
                  <label for="email-log" class="form-label">Email</label>
                  <input type="email" class="form-control" id="email-log" v-model="form.email" required>
                </div>
                <div class="mb-3">
                  <label for="password-log" class="form-label">Contraseña</label>
                  <input type="password" class="form-control" id="password-log" v-model="form.password" required>
                </div>
                <div v-if="error" class="alert alert-danger">{{ error }}</div>
                <button type="submit" class="btn btn-primary">Iniciar Sesión</button>
              </form>
            </div>
          </div>
          <div class="card-footer text-center">
            <a href="#" @click.prevent="isLogin = !isLogin">
              {{ isLogin ? '¿No tienes una cuenta? Regístrate' : '¿Ya tienes una cuenta? Inicia Sesión' }}
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import axios from 'axios';
import { useRouter } from 'vue-router';

const isLogin = ref(true);
const form = ref({
  name: '',
  email: '',
  'password': '',
});
const error = ref(null);
const router = useRouter();

const register = async () => {
  try {
    error.value = null;
    await axios.post('/api/register', form.value);
    login();
  } catch (err) {
    if (err.response && err.response.data.errors) {
      error.value = Object.values(err.response.data.errors).flat().join(' ');
    } else {
      error.value = "Ocurrió un error al registrar. Por favor, intenta de nuevo.";
    }
  }
};

const login = async () => {
  try {
    error.value = null;
    const response = await axios.post('/api/login', form.value);
    localStorage.setItem('access_token', response.data.access_token);
    // Añade esta línea para guardar el nombre del usuario
    localStorage.setItem('user_name', response.data.user.name); 
    axios.defaults.headers.common['Authorization'] = `Bearer ${response.data.access_token}`;
    router.push('/tasks');
  } catch (err) {
    if (err.response && err.response.data.message) {
      error.value = err.response.data.message;
    } else {
      error.value = "Credenciales inválidas. Por favor, intenta de nuevo.";
    }
  }
};
</script>