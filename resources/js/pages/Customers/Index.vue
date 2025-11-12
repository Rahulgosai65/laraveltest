<template>
  <AppLayout>
    <div class="p-6">
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Customers</h1>
        <Link :href="create().url" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
          Add Customer
        </Link>
      </div>

      <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
          <table class="min-w-full">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">City</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">State</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Country</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Web</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">GSTIN</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Modified By</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Modified On</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Created By</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Created On</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              <tr v-for="customer in customers.data" :key="customer.id">
                <td class="px-6 py-4 whitespace-nowrap">{{ customer.customer }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ customer.customer_code }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ customer.city.city }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ customer.city.state.state }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ customer.city.state.country.country }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ customer.phone_no || '-' }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ customer.email_id || '-' }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ customer.web_address || '-' }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ customer.gstin || '-' }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ customer.modified_by }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ formatDate(customer.updated_at) }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ customer.created_by }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ formatDate(customer.created_at) }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                  <Link :href="show(customer.id).url" class="text-green-600 hover:text-green-900 mr-3">
                    View
                  </Link>
                  <Link :href="edit(customer.id).url" class="text-blue-600 hover:text-blue-900 mr-3">
                    Edit
                  </Link>
                  <button @click="deleteCustomer(customer.id)" class="text-red-600 hover:text-red-900">
                    Delete
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div v-if="customers.links.length > 3" class="mt-6 flex justify-center">
        <nav class="flex space-x-2">
          <Link
            v-for="link in customers.links"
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
import { index, create, show, edit, destroy } from '@/routes/customers'

defineProps({
  customers: Object
})

const formatDate = (date) => {
  return new Date(date).toLocaleDateString()
}

const deleteCustomer = (id) => {
  if (confirm('Are you sure you want to delete this customer?')) {
    router.delete(destroy(id).url)
  }
}
</script>