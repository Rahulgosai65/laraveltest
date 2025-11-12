<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\City;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::with(['city.state.country'])->orderBy('created_at', 'desc')->paginate(10);
        
        return Inertia::render('Customers/Index', [
            'customers' => $customers
        ]);
    }

    public function create()
    {
        $cities = City::with(['state.country'])->orderBy('city')->get();
        
        return Inertia::render('Customers/Create', [
            'cities' => $cities
        ]);
    }

    public function store(Request $request)
    {
        $rules = [
            'customer_code' => 'required|string|max:255|unique:customers',
            'customer' => 'required|string|max:255',
            'address' => 'nullable|string',
            'city_id' => 'required|exists:cities,id',
            'pin_code' => 'nullable|string|max:10',
            'phone_no' => 'nullable|string|max:20',
            'email_id' => 'nullable|email|max:255',
            'web_address' => 'nullable|string|max:255',
            'gstin' => 'nullable|string|size:15',
            'pan' => 'nullable|string|size:10',
            'payment_terms' => 'nullable|string|max:255',
            'contact_person' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'contact_phone_no' => 'nullable|string|max:20',
            'mobile_no' => 'nullable|string|max:15',
            'contact_email_id' => 'nullable|email|max:255',
        ];

        if ($request->sms_option) {
            $rules['mobile_no'] = 'required|string|max:15';
        }

        if ($request->email_option) {
            $rules['contact_email_id'] = 'required|email|max:255';
        }

        $request->validate($rules);

        Customer::create([
            'customer_code' => $request->customer_code,
            'customer' => $request->customer,
            'address' => $request->address,
            'city_id' => $request->city_id,
            'pin_code' => $request->pin_code,
            'phone_no' => $request->phone_no,
            'email_id' => $request->email_id,
            'web_address' => $request->web_address,
            'gstin' => $request->gstin,
            'pan' => $request->pan,
            'payment_terms' => $request->payment_terms,
            'contact_person' => $request->contact_person,
            'designation' => $request->designation,
            'contact_phone_no' => $request->contact_phone_no,
            'mobile_no' => $request->mobile_no,
            'contact_email_id' => $request->contact_email_id,
            'sms_report' => $request->sms_option === 'report',
            'sms_invoice' => $request->sms_option === 'invoice',
            'email_report' => $request->email_option === 'report',
            'email_invoice' => $request->email_option === 'invoice',
            'created_by' => auth()->user()->name ?? 'System',
            'modified_by' => auth()->user()->name ?? 'System'
        ]);

        return redirect()->route('customers.index')->with('success', 'Customer created successfully');
    }

    public function show(Customer $customer)
    {
        return Inertia::render('Customers/Show', [
            'customer' => $customer->load(['city.state.country'])
        ]);
    }

    public function edit(Customer $customer)
    {
        $cities = City::with(['state.country'])->orderBy('city')->get();
        
        return Inertia::render('Customers/Edit', [
            'customer' => $customer->load(['city.state.country']),
            'cities' => $cities
        ]);
    }

    public function update(Request $request, Customer $customer)
    {
        $rules = [
            'customer_code' => 'required|string|max:255|unique:customers,customer_code,' . $customer->id,
            'customer' => 'required|string|max:255',
            'address' => 'nullable|string',
            'city_id' => 'required|exists:cities,id',
            'pin_code' => 'nullable|string|max:10',
            'phone_no' => 'nullable|string|max:20',
            'email_id' => 'nullable|email|max:255',
            'web_address' => 'nullable|string|max:255',
            'gstin' => 'nullable|string|size:15',
            'pan' => 'nullable|string|size:10',
            'payment_terms' => 'nullable|string|max:255',
            'contact_person' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'contact_phone_no' => 'nullable|string|max:20',
            'mobile_no' => 'nullable|string|max:15',
            'contact_email_id' => 'nullable|email|max:255',
        ];

        if ($request->sms_option) {
            $rules['mobile_no'] = 'required|string|max:15';
        }

        if ($request->email_option) {
            $rules['contact_email_id'] = 'required|email|max:255';
        }

        $request->validate($rules);

        $customer->update([
            'customer_code' => $request->customer_code,
            'customer' => $request->customer,
            'address' => $request->address,
            'city_id' => $request->city_id,
            'pin_code' => $request->pin_code,
            'phone_no' => $request->phone_no,
            'email_id' => $request->email_id,
            'web_address' => $request->web_address,
            'gstin' => $request->gstin,
            'pan' => $request->pan,
            'payment_terms' => $request->payment_terms,
            'contact_person' => $request->contact_person,
            'designation' => $request->designation,
            'contact_phone_no' => $request->contact_phone_no,
            'mobile_no' => $request->mobile_no,
            'contact_email_id' => $request->contact_email_id,
            'sms_report' => $request->sms_option === 'report',
            'sms_invoice' => $request->sms_option === 'invoice',
            'email_report' => $request->email_option === 'report',
            'email_invoice' => $request->email_option === 'invoice',
            'modified_by' => auth()->user()->name ?? 'System'
        ]);

        return redirect()->route('customers.index')->with('success', 'Customer updated successfully');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully');
    }
}