<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;

class PropertyController extends Controller
{
    // Display a listing of the properties
    public function index()
    {
        try {
            $properties = Property::all();
            return response()->json($properties, 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'Error fetching properties', 'error' => $e->getMessage()], 500);
        }
    }

    // Store a newly created property
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'year_built' => 'nullable|integer',
                'living_area_sqft' => 'nullable|integer',
                'bedrooms' => 'nullable|integer',
                'bathrooms' => 'nullable|integer',
                'no_of_units' => 'nullable|integer',
                'last_sale_date' => 'nullable|date',
                'property_vacant' => 'nullable|boolean',
                'mail_vacant' => 'nullable|boolean',
                'owner_name' => 'nullable|string',
                'apn' => 'nullable|string',
                'owner_type' => 'nullable|string',
                'ownership_length' => 'nullable|integer',
                'owner_occupied' => 'nullable|boolean',
                'skiped_traced' => 'nullable|boolean',
                'opt_out' => 'nullable|boolean',
                'estimated_rent' => 'nullable|string',
                'updated_on' => 'nullable|date',
                'capacity' => 'nullable|integer',
                'address' => 'nullable|string',
                'estimated_value' => 'nullable|string',
                'confidence_score' => 'nullable|string',
                'estimated_equity' => 'nullable|string',
                'imageUpload' => 'required|array',
                'imageUpload.*' => 'mimes:png,jpg,jpeg|max:10000',
            ]);

            $imagePaths = [];
            if ($request->hasFile('imageUpload')) {
                foreach ($request->file('imageUpload') as $file) {
                    $fileName = time() . '_' . $file->getClientOriginalName();
                    $destinationPath = public_path('assets/images/properties');
                    $file->move($destinationPath, $fileName);
                    $imagePaths[] = env('BASE_URL') . 'assets/images/properties/' . $fileName;
                }
            }

            $validatedData['imageURL'] = implode(',', $imagePaths);
            $property = Property::create($validatedData);

            return response()->json($property, 201);
        } catch (Exception $e) {
            return response()->json(['message' => 'Error storing property', 'error' => $e->getMessage()], 500);
        }
    }

    // Display a specific property
    public function show($id)
    {
        try {
            $property = Property::findOrFail($id);
            return response()->json($property, 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Property not found'], 404);
        } catch (Exception $e) {
            return response()->json(['message' => 'Error fetching property', 'error' => $e->getMessage()], 500);
        }
    }


    public function editProperty(Request $request, $id)
    {
        try {
            $data = $request->all();

            // Decode deletedImages to ensure it's an array
            $deletedImages = isset($data['deletedImages']) ? json_decode($data['deletedImages'], true) : [];
            // Validate the incoming request data
            $validatedData = $request->validate([
                'year_built' => 'nullable|integer',
                'living_area_sqft' => 'nullable|integer',
                'bedrooms' => 'nullable|integer',
                'bathrooms' => 'nullable|integer',
                'no_of_units' => 'nullable|integer',
                'last_sale_date' => 'nullable|date',
                'property_vacant' => 'nullable|boolean',
                'mail_vacant' => 'nullable|boolean',
                'owner_name' => 'nullable|string',
                'apn' => 'nullable|string',
                'owner_type' => 'nullable|string',
                'ownership_length' => 'nullable|integer',
                'owner_occupied' => 'nullable|boolean',
                'skiped_traced' => 'nullable|boolean',
                'opt_out' => 'nullable|boolean',
                'estimated_rent' => 'nullable|string',
                'updated_on' => 'nullable|date',
                'capacity' => 'nullable|integer',
                'address' => 'nullable|string',
                'estimated_value' => 'nullable|string',
                'confidence_score' => 'nullable|string',
                'estimated_equity' => 'nullable|string',
                'imageUpload' => 'nullable|array',
                'imageUpload.*' => 'mimes:png,jpg,jpeg|max:10000',
            ]);

            // Handle deleted images if provided
            if (!is_array($deletedImages)) {
                throw new \Exception("Invalid deletedImages format");
            }

            // Remove files from the system if deletedImages is provided
            foreach ($deletedImages as $fileName) {
                $filePath = public_path('assets/images/properties/' . $fileName);
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }
            // Handle the image upload if provided
            $imagePaths = [];
            if ($request->hasFile('imageUpload')) {
                foreach ($request->file('imageUpload') as $file) {
                    $fileName = time() . '_' . $file->getClientOriginalName();
                    $destinationPath = public_path('assets/images/properties');
                    $file->move($destinationPath, $fileName);
                    $imagePaths[] = env('BASE_URL') . 'assets/images/properties/' . $fileName;
                }
            }
            if (isset($data['previousImageUploaded'])) {
                if (is_array($data['previousImageUploaded'])) {
                    $previousImageString = implode(',', $data['previousImageUploaded']);
                } else {
                    $previousImageString = $data['previousImageUploaded'];
                }
            } else {
                // Default to an empty string if the key does not exist
                $previousImageString = '';
            }

            // Combine new and previous image paths into a single string
            $imagePathsString = '';
            if (!empty($imagePaths)) {
                $imagePathsString = implode(',', $imagePaths);
            }

            if (!empty($previousImageString)) {
                $imagePathsString = $imagePathsString
                    ? $imagePathsString . ',' . $previousImageString
                    : $previousImageString;
            }

            $property = Property::findOrFail($id);
            $property->update([
                'year_built' => $validatedData['year_built'] ?? $property->year_built,
                'living_area_sqft' => $validatedData['living_area_sqft'] ?? $property->living_area_sqft,
                'bedrooms' => $validatedData['bedrooms'] ?? $property->bedrooms,
                'bathrooms' => $validatedData['bathrooms'] ?? $property->bathrooms,
                'no_of_units' => $validatedData['no_of_units'] ?? $property->no_of_units,
                'last_sale_date' => $validatedData['last_sale_date'] ?? $property->last_sale_date,
                'property_vacant' => isset($validatedData['property_vacant']) ? (bool) $validatedData['property_vacant'] : $property->property_vacant,
                'mail_vacant' => isset($validatedData['mail_vacant']) ? (bool) $validatedData['mail_vacant'] : $property->mail_vacant,
                'owner_name' => $validatedData['owner_name'] ?? $property->owner_name,
                'apn' => $validatedData['apn'] ?? $property->apn,
                'owner_type' => $validatedData['owner_type'] ?? $property->owner_type,
                'ownership_length' => $validatedData['ownership_length'] ?? $property->ownership_length,
                'owner_occupied' => isset($validatedData['owner_occupied']) ? (bool) $validatedData['owner_occupied'] : $property->owner_occupied,
                'skiped_traced' => isset($validatedData['skiped_traced']) ? (bool) $validatedData['skiped_traced'] : $property->skiped_traced,
                'opt_out' => isset($validatedData['opt_out']) ? (bool) $validatedData['opt_out'] : $property->opt_out,
                'estimated_rent' => $validatedData['estimated_rent'] ?? $property->estimated_rent,
                'updated_on' => $validatedData['updated_on'] ?? $property->updated_on,
                'capacity' => $validatedData['capacity'] ?? $property->capacity,
                'address' => $validatedData['address'] ?? $property->address,
                'estimated_value' => $validatedData['estimated_value'] ?? $property->estimated_value,
                'confidence_score' => $validatedData['confidence_score'] ?? $property->confidence_score,
                'estimated_equity' => $validatedData['estimated_equity'] ?? $property->estimated_equity,

                // Image URL handling
                'imageURL' => $imagePathsString ?: $property->imageURL,

            ]);

            // Return a success response
            return response()->json([
                'message' => 'Property updated successfully!',
                'data' => $property
            ], 200); // Status code 200 for success

        } catch (\Illuminate\Validation\ValidationException $e) {
            // Handle validation errors
            return response()->json([
                'message' => 'Validation error!',
                'errors' => $e->errors()
            ], 422); // Status code 422 for validation failure

        } catch (\Exception $e) {
            // Handle any other errors
            return response()->json([
                'message' => 'Something went wrong!',
                'error' => $e->getMessage()
            ], 500); // Status code 500 for server error
        }
    }
    public function update(Request $request, $id)
    {
        try {
            // dd($request->all());
            $property = Property::findOrFail($id);

            $validatedData = $request->validate([
                'year_built' => 'nullable|integer',
                'living_area_sqft' => 'nullable|integer',
                'bedrooms' => 'nullable|integer',
                'bathrooms' => 'nullable|integer',
                'no_of_units' => 'nullable|integer',
                'last_sale_date' => 'nullable|date',
                'property_vacant' => 'nullable|boolean',
                'mail_vacant' => 'nullable|boolean',
                'owner_name' => 'nullable|string',
                'apn' => 'nullable|string',
                'owner_type' => 'nullable|string',
                'ownership_length' => 'nullable|integer',
                'owner_occupied' => 'nullable|boolean',
                'skiped_traced' => 'nullable|boolean',
                'opt_out' => 'nullable|boolean',
                'estimated_rent' => 'nullable|string',
                'updated_on' => 'nullable|date',
                'capacity' => 'nullable|integer',
                'address' => 'nullable|string',
                'estimated_value' => 'nullable|string',
                'confidence_score' => 'nullable|string',
                'estimated_equity' => 'nullable|string',
                'imageUpload' => 'nullable|array',
                'imageUpload.*' => 'mimes:png,jpg,jpeg|max:10000',
            ]);

            if ($request->hasFile('imageUpload')) {
                $imagePaths = [];
                foreach ($request->file('imageUpload') as $file) {
                    $fileName = time() . '_' . $file->getClientOriginalName();
                    $destinationPath = public_path('assets/images/properties');
                    $file->move($destinationPath, $fileName);
                    $imagePaths[] = env('BASE_URL') . 'assets/images/properties/' . $fileName;
                }
                $validatedData['imageURL'] = implode(',', $imagePaths);
            }

            $property->update($validatedData);
            return response()->json($property, 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Property not found'], 404);
        } catch (Exception $e) {
            return response()->json(['message' => 'Error updating property', 'error' => $e->getMessage()], 500);
        }
    }

    // Delete a specific property
    public function destroy($id)
    {
        try {
            $property = Property::findOrFail($id);
            $property->delete();
            return response()->json(['message' => 'Property deleted successfully'], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Property not found'], 404);
        } catch (Exception $e) {
            return response()->json(['message' => 'Error deleting property', 'error' => $e->getMessage()], 500);
        }
    }
}
