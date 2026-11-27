<?php

namespace App\Http\Controllers;
use App\Models\ContactUs;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Exception;

class ContactUsController extends Controller
{
    public function store(Request $request)
    {
        try {
            // Validate the incoming request data
            $validatedData = $request->validate([
                'name' => 'required|string',
                'email' => 'required|email',
                'phone' => 'nullable|string',
                'subject' => 'nullable|string',
                'enquiry' => 'required|string',
            ]);
    
            // Store the validated data in the local database
            $resource = ContactUs::create($validatedData);
    
            // Prepare payload for the external API
            $apiPayload = [
                'name' => $validatedData['name'],
                'email' => $validatedData['email'],
                'phone' => $validatedData['phone'] ?? null,
                'subject' => $validatedData['subject'] ?? null,
                'tags' => ['contact us'], // Static tag to categorize the enquiry
                'customField' => [
                    'awy6avWkUFbm8N9140Wx' => $validatedData['enquiry'], // Mapping enquiry to custom field
                ],
            ];
    
            // Retrieve Bearer token from the environment file (.env)
            $bearerToken = env('GOHIGHLEVEL_API_TOKEN');
    
            // Send data to the external API
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $bearerToken,
                'Content-Type' => 'application/json',
            ])->post('https://rest.gohighlevel.com/v1/contacts/', $apiPayload);
    
            // Check if the external API request was successful
            if ($response->successful()) {
                return response()->json([
                    'message' => 'Your enquiry has been submitted successfully!',
                    'data' => $resource,
                    'external_api_response' => $response->json(),
                ], 201);
            }
    
            // Handle API errors and return a meaningful response
            return response()->json([
                'message' => 'Your enquiry has been submitted successfully',
                'data' => $resource,
                'external_api_error' => $response->json(),
            ], 201);
        } catch (Exception $e) {
            // Handle any unexpected errors
            return response()->json([
                'message' => 'An error occurred while processing your request.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    public function getAllEnquiries()
    {
        try {
            $enquiries = ContactUs::orderBy('id', 'desc')->get();

            if ($enquiries->isEmpty()) {
                return response()->json([
                    'message' => 'No record found!',
                    'data' => []
                ], 200); // Status code 200 for no content
            }

            return response()->json([
                'message' => 'Enquiries found successfully!',
                'data' => $enquiries
            ], 201); // Status code 201 for successful data retrieval

        } catch (\Exception $e) {
            // Handle any errors
            return response()->json([
                'message' => 'Something went wrong!',
                'error' => $e->getMessage()
            ], 500); // Status code 500 for server error
        }
    }
}
