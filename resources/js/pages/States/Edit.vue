<template>
  <AppLayout>
    <div class="p-6">
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Edit State</h1>
        <Link :href="index().url" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
          Back
        </Link>
      </div>

      <div class="bg-white shadow rounded-lg p-6">
        <form @submit.prevent="submit">
          <div class="mb-4">
            <label for="state" class="block text-sm font-medium text-gray-700 mb-2">
              State *
            </label>
            <input
              id="state"
              v-model="form.state"
              type="text"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
              required
            />
            <div v-if="form.errors.state" class="text-red-500 text-sm mt-1">
              {{ form.errors.state }}
            </div>
          </div>

          <div class="mb-4">
            <label for="country_id" class="block text-sm font-medium text-gray-700 mb-2">
              Country *
            </label>
            <select
              id="country_id"
              v-model="form.country_id"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
              required
              @change="onCountryChange"
            >
              <option value="">Select Country</option>
              <option v-for="country in countries" :key="country.id" :value="country.id">
                {{ country.country }}
              </option>
            </select>
            <div v-if="form.errors.country_id" class="text-red-500 text-sm mt-1">
              {{ form.errors.country_id }}
            </div>
          </div>

          <div class="mb-4">
            <label for="state_code" class="block text-sm font-medium text-gray-700 mb-2">
              State Code {{ isIndiaSelected ? '*' : '' }}
            </label>
            <input
              id="state_code"
              v-model="form.state_code"
              type="number"
              :disabled="!isIndiaSelected"
              :required="isIndiaSelected"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-100"
            />
            <div v-if="form.errors.state_code" class="text-red-500 text-sm mt-1">
              {{ form.errors.state_code }}
            </div>
          </div>

          <div class="flex gap-4">
            <button
              type="submit"
              :disabled="form.processing"
              class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 disabled:opacity-50"
            >
              {{ form.processing ? 'Updating...' : 'Update State' }}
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
import { computed } from 'vue'
import AppLayout from '@/layouts/AppLayout.vue'
import { index, update } from '@/routes/states'

const props = defineProps({
  state: Object,
  countries: Array
})

const form = useForm({
  state: props.state.state,
  country_id: props.state.country_id,
  state_code: props.state.state_code || ''
})

const isIndiaSelected = computed(() => {
  const selectedCountry = props.countries.find(c => c.id == form.country_id)
  return selectedCountry?.country === 'India'
})

const onCountryChange = () => {
  if (!isIndiaSelected.value) {
    form.state_code = ''
  }
}

const submit = () => {
  form.put(update(props.state.id).url)
}
</script>