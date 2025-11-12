<template>
  <AppLayout>
    <div class="p-6">
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Edit Country</h1>
        <Link :href="index().url" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
          Back
        </Link>
      </div>

    <div class="bg-white shadow rounded-lg p-6">
      <form @submit.prevent="submit">
        <div class="mb-4">
          <label for="country" class="block text-sm font-medium text-gray-700 mb-2">
            Country *
          </label>
          <input
            id="country"
            v-model="form.country"
            type="text"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            required
          />
          <div v-if="form.errors.country" class="text-red-500 text-sm mt-1">
            {{ form.errors.country }}
          </div>
        </div>

        <div class="flex gap-4">
          <button
            type="submit"
            :disabled="form.processing"
            class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 disabled:opacity-50"
          >
            {{ form.processing ? 'Updating...' : 'Update Country' }}
          </button>
          <Link :href="index().url" class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400">
            Cancel
          </Link>
        </div>
      </form>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import { index, update } from '@/routes/countries'

const props = defineProps({
  country: Object
})

const form = useForm({
  country: props.country.country
})

const submit = () => {
  form.put(update(props.country.id).url)
}
</script>