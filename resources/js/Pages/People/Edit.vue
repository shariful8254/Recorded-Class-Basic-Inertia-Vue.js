<script setup>
import  { useForm,router } from '@inertiajs/vue3'

const props = defineProps(['person'])



const form = useForm({
    id: props.person.id,
  name: props.person.name,
  email: props.person.email,
  age: props.person.age
})

function save() {
form.put(`/people/${props.person.id}`)

}

</script>
<template>

<h1>Create Person</h1>
<div v-if="$page.props.flash.success" style="color:green">
{{ $page.props.flash.success }}
</div>

<form @submit.prevent="save">
  <label >Name:
    <input type="text" name="name" v-model="form.name">
  </label>
<div style="color:red" v-if="form.errors.name">
{{ form.errors.name }}

</div>


  <label >Email:
    <input type="email" name="email" v-model="form.email">
  </label>
<div style="color:red ;" v-if="form.errors.email">
{{ form.errors.email }}

</div>


    <label >Age:
    <input type="number" name=" age" v-model="form.age">
    </label>
  <div style="color:red" v-if="form.errors.age">
{{ form.errors.age }}

</div>
<button type="submit"  class="success">Save Person</button>

</form>

<button class="active" @click="router.visit('/people')">Go To Index</button>
</template>

<style scoped></style>
