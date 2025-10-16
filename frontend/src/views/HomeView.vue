<script setup>
import { reactive, watch, ref } from 'vue';
import {useDescription} from '../stores/test';
import axios from 'axios';


axios.defaults.withCredentials = true; // Ensure cookies are sent with requests
axios.defaults.withXSRFToken = true; // Enable XSRF protection
axios.defaults.baseURL = 'http://localhost:8000'; // Set the base URL for API requests


const description = ref('') ;
const descriptionStore = useDescription();
const responsePhp = ref('');

const register = async () => {
  console.log('Registering user...');
  await axios.get('/sanctum/csrf-cookie');

  try {
    const response = await axios.post('/api/register', {
      name: 'John Doe55',
      email: 'joha55n@doe.com',
      password: 'password1233',
      password_confirmation: 'password1233',
    });
    
    console.log('Registration successful:', response.data);
    // responsePhp.value = response.data;
  } catch (error) {
    // console.error('Validation errors:', error.response.data.errors);
    console.error('Registration failed:', error.response ? error.response.data : error.message);
  }
}; 


const testeRota = async () => {
  try {
    console.log('rota ...');
    const response = await axios.get('/api/teste');
    console.log('User data:', response.data);
    responsePhp.value = response.data;
  } catch (error) {
    console.error('Error fetching user data:', error.response ? error.response.data : error.message);
  }
};

const testeRotaToken = async () => {
  try {
    console.log('rota02 ...');
    await axios.get('/sanctum/csrf-cookie');
    const response = await axios.get('/api/teste02');
    console.log('User data:', response.data);
    // responsePhp.value = response.data;
  } catch (error) {
    console.error('Error fetching user data:', error.response ? error.response.data : error.message);
  }
};
 

const teste = () => {
    descriptionStore.setDescription(description);
    // descriptionPenia.value = description;
    
}

watch([description], () => {

});
</script>
<template>
  <main>
    <h2>Hello in HOME</h2>

    <input type="text" class="form-control" id="description"
      placeholder="Description" v-model="description">

    {{ description }}
    <br/>
    <button class="btn btn-danger flex-grow-1 me-2" @click="teste()">PINIA</button>
    <br/>
    <button class="btn btn-danger flex-grow-1 me-2" @click="register()">register</button>
    <br/>
    <button class="btn btn-danger flex-grow-1 me-2" @click="testeRota()">testeRota</button>
    <br/>
    <button class="btn btn-danger flex-grow-1 me-2" @click="testeRotaToken()">testeRotaToken</button>
    <br/>

    <p> HOME - I'll show pinia:..</p>
    {{ descriptionStore.currentDescription }}
    <br><br>
    <p> response PHP:..</p>
    {{ responsePhp }}

  </main>
</template>  
