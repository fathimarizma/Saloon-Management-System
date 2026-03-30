<template>
  <!-- Card display , title, content, color -->
  <div class="card" :style="{ backgroundColor: color }">
    <h2>{{ title }}</h2>
    <p>{{ content }}</p>
    <button @click="handleClick">Click Me</button>
  </div>
</template>

<script setup>
/* Card pass data: title, content, color */
const props = defineProps({
  title: String,
  content: String,
  color: String,
});

/* Card click  alert  function */
const handleClick = () => {
  alert(`You clicked the card titled "${props.title}"`);
};
</script>
