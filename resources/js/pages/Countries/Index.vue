<template>
  <AppLayout>
    <div class="p-6">
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Countries</h1>
        <Link :href="create().url" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
          Add Country
        </Link>
      </div>

    <div class="bg-white shadow rounded-lg overflow-hidden">
      <table class="min-w-full">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Country</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Modified By</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Modified On</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Created By</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Created On</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <tr v-for="country in countries.data" :key="country.id">
            <td class="px-6 py-4 whitespace-nowrap">{{ country.country }}</td>
            <td class="px-6 py-4 whitespace-nowrap">{{ country.modified_by }}</td>
            <td class="px-6 py-4 whitespace-nowrap">{{ formatDate(country.updated_at) }}</td>
            <td class="px-6 py-4 whitespace-nowrap">{{ country.created_by }}</td>
            <td class="px-6 py-4 whitespace-nowrap">{{ formatDate(country.created_at) }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
              <Link :href="edit(country.id).url" class="text-blue-600 hover:text-blue-900 mr-3">
                Edit
              </Link>
              <button @click="deleteCountry(country.id)" class="text-red-600 hover:text-red-900">
                Delete
              </button>
            </td>
          </tr>
        </tbody>
      </table>
      </div>

      <div v-if="countries.links.length > 3" class="mt-6 flex justify-center">
        <nav class="flex space-x-2">
          <Link
            v-for="link in countries.links"
            :key="link.label"
            :href="link.url"
            :class="[
              'px-3 py-2 text-sm rounded-md',
              link.active
                ? 'bg-blue-500 text-white'
                : link.url
                ? 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50'
                : 'bg-gray-100 text-gray-400 cursor-not-allowed'
            ]"
            v-html="link.label"
          />
        </nav>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import { index, create, edit, destroy } from '@/routes/countries'

defineProps({
  countries: Object
})

const formatDate = (date) => {
  return new Date(date).toLocaleDateString()
}

const deleteCountry = (id) => {
  if (confirm('Are you sure you want to delete this country?')) {
    router.delete(destroy(id).url)
  }
}
</script>