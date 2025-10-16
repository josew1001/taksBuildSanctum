<script setup lang="ts">

</script>

<template>
  <!-- bootstrap -->
        <link rel="stylesheet" href="/bootstrap-5.2.3/dist/css/bootstrap-grid.css">   
        <link rel="stylesheet" href="/bootstrap-5.2.3/dist/css/bootstrap-reboot.css">   
        <link rel="stylesheet" href="/bootstrap-5.2.3/dist/css/utilities.css">   
        <link rel="stylesheet" href="/bootstrap-5.2.3/dist/css/bootstrap.css"> 
  <nav>
    <RouterLink to="/">Home</RouterLink>
    <RouterLink to="/about">About</RouterLink>
    <RouterLink to="/task">Task Manager</RouterLink>
    <RouterLink to="/tasks/taskDescription"> Task Description</RouterLink>
  </nav>
  <main>
    <RouterView/>
  </main>
  
</template>

<style scoped></style>
