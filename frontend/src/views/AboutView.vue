<script setup>
import { reactive, watch, ref } from 'vue';
import {useDescription} from '../stores/test';

    const description = ref('') ;
    const descriptionStore = useDescription();


</script>
<template>
  <main>
    <h2> Hello in ABOUT </h2>
    <p> ABOUT - I'll show pinia:..</p>
    {{ descriptionStore.currentDescription }}
  </main>
</template>  