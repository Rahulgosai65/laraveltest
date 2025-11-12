<template>
  <AppLayout>
    <div class="p-6">
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Customer Details</h1>
        <div class="flex gap-2">
          <Link :href="edit(customer.id).url" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
            Edit
          </Link>
          <Link :href="index().url" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
            Back
          </Link>
        </div>
      </div>

      <div class="bg-white shadow rounded-lg p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Customer Code -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Customer Code</label>
            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">{{ customer.customer_code }}</div>
          </div>

          <!-- Customer -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Customer</label>
            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">{{ customer.customer }}</div>
          </div>

          <!-- Address -->
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md min-h-[80px]">{{ customer.address || '-' }}</div>
          </div>

          <!-- City -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">City</label>
            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">{{ customer.city.city }}</div>
          </div>

          <!-- Pin Code -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Pin Code</label>
            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">{{ customer.pin_code || '-' }}</div>
          </div>

          <!-- State -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">State</label>
            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">{{ customer.city.state.state }}</div>
          </div>

          <!-- State Code -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">State Code</label>
            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">{{ customer.city.state.state_code || '-' }}</div>
          </div>

          <!-- Country -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Country</label>
            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">{{ customer.city.state.country.country }}</div>
          </div>

          <!-- Phone No -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Phone No.</label>
            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">{{ customer.phone_no || '-' }}</div>
          </div>

          <!-- Email ID -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Email ID</label>
            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">{{ customer.email_id || '-' }}</div>
          </div>

          <!-- Web Address -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Web Address</label>
            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">{{ customer.web_address || '-' }}</div>
          </div>

          <!-- GSTIN -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">GSTIN</label>
            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">{{ customer.gstin || '-' }}</div>
          </div>

          <!-- PAN -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">PAN</label>
            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">{{ customer.pan || '-' }}</div>
          </div>

          <!-- Payment Terms -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Payment Terms</label>
            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">{{ customer.payment_terms || '-' }}</div>
          </div>

          <!-- Contact Person -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Contact Person</label>
            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">{{ customer.contact_person }}</div>
          </div>

          <!-- Designation -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Designation</label>
            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">{{ customer.designation || '-' }}</div>
          </div>

          <!-- Contact Phone No -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Contact Phone No.</label>
            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">{{ customer.contact_phone_no || '-' }}</div>
          </div>

          <!-- Mobile No -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Mobile No.</label>
            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">{{ customer.mobile_no || '-' }}</div>
          </div>

          <!-- Contact Email ID -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Contact Email ID</label>
            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">{{ customer.contact_email_id || '-' }}</div>
          </div>

          <!-- SMS Options -->
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">Send SMS For</label>
            <div class="flex gap-4">
              <span class="px-3 py-1 rounded-full text-sm" :class="customer.sms_report ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600'">
                Report: {{ customer.sms_report ? 'Yes' : 'No' }}
              </span>
              <span class="px-3 py-1 rounded-full text-sm" :class="customer.sms_invoice ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600'">
                Invoice: {{ customer.sms_invoice ? 'Yes' : 'No' }}
              </span>
            </div>
          </div>

          <!-- Email Options -->
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">Send Email For</label>
            <div class="flex gap-4">
              <span class="px-3 py-1 rounded-full text-sm" :class="customer.email_report ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600'">
                Report: {{ customer.email_report ? 'Yes' : 'No' }}
              </span>
              <span class="px-3 py-1 rounded-full text-sm" :class="customer.email_invoice ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600'">
                Invoice: {{ customer.email_invoice ? 'Yes' : 'No' }}
              </span>
            </div>
          </div>

          <!-- Audit Fields -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Created By</label>
            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">{{ customer.created_by }}</div>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Created On</label>
            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">{{ formatDate(customer.created_at) }}</div>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Modified By</label>
            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">{{ customer.modified_by }}</div>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Modified On</label>
            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">{{ formatDate(customer.updated_at) }}</div>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import { index, edit } from '@/routes/customers'

defineProps({
  customer: Object
})

const formatDate = (date) => {
  return new Date(date).toLocaleDateString()
}
</script>