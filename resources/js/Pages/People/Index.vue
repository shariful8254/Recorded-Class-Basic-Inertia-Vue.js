<script setup>
import { router } from '@inertiajs/vue3'

defineProps([
    'people'
])

function goToCreate() {
    router.visit('/people/create')
}

function goToEdit(id) {
    router.visit(`people/${id}/edit`)
}

function deletePerson(id) {
    if (confirm('Are you sure you want to delete this person?')) {
    router.delete(`/people/${id}`)

}
}
</script>

<template>
<h1>People List</h1>
<div v-if="$page.props.flash.success" style="color:green">
{{ $page.props.flash.success }}
</div>

<ul>
    <li v-for="person in people" >
     {{ person.id }} -  {{ person.name }} - {{ person.email }} - {{ person.age }} -
        <button class="active" @click="goToEdit(person.id)">Edit Person</button> -
        <button class="danger" @click="deletePerson(person.id)">Delete Person</button>

    </li>
    <li v-if="people.length === 0">No people found.</li>

</ul>

<button @click="goToCreate" class="success">Create New Person</button>
</template>
