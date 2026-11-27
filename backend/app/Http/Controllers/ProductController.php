<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function getAllProducts()
    {
        try {
            // Retrieve products and order by id in descending order
            $products = Product::orderBy('id', 'desc')->get();

            // Check if the products collection is empty
            if ($products->isEmpty()) {
                return response()->json([
                    'message' => 'No record found!',
                    'data' => []
                ], 200); // Status code 200 for no content
            }

            return response()->json([
                'message' => 'Products retrieved successfully!',
                'data' => $products
            ], 201); // Status code 201 for successful data retrieval

        } catch (\Exception $e) {
            // Handle any errors
            return response()->json([
                'message' => 'Something went wrong!',
                'error' => $e->getMessage()
            ], 500); // Status code 500 for server error
        }
    }
    public function getYachtForSaleProducts()
    {
        try {
            // Retrieve the category ID for the title 'Yacht for sale'
            $category = Category::where('title', 'Yacht for sale')->first();

            // Check if the category exists
            if (!$category) {
                return response()->json([
                    'message' => 'Category with title "Yacht for sale" not found!',
                    'data' => []
                ], 404); // Status code 404 for not found
            }

            // Retrieve products based on the category ID and order by id in descending order
            $products = Product::where('categoryID', $category->id)
                ->orderBy('id', 'desc')
                ->get();

            // Check if the products collection is empty
            if ($products->isEmpty()) {
                return response()->json([
                    'message' => 'No products found for the selected category!',
                    'data' => []
                ], 200); // Status code 200 for no content
            }

            return response()->json([
                'message' => 'Products retrieved successfully!',
                'data' => $products
            ], 201); // Status code 201 for successful data retrieval

        } catch (\Exception $e) {
            // Handle any errors
            return response()->json([
                'message' => 'Something went wrong!',
                'error' => $e->getMessage()
            ], 500); // Status code 500 for server error
        }
    }

    public function getCharterYachtsProducts()
    {
        try {
            // Retrieve the category ID for the title 'Charter Yachts'
            $category = Category::where('title', 'Charter Yachts')->first();

            // Check if the category exists
            if (!$category) {
                return response()->json([
                    'message' => 'Category with title "Charter Yachts" not found!',
                    'data' => []
                ], 404); // Status code 404 for not found
            }

            // Retrieve products based on the category ID and order by id in descending order
            $products = Product::where('categoryID', $category->id)
                ->orderBy('id', 'desc')
                ->get();

            // Check if the products collection is empty
            if ($products->isEmpty()) {
                return response()->json([
                    'message' => 'No products found for the selected category!',
                    'data' => []
                ], 200); // Status code 200 for no content
            }

            return response()->json([
                'message' => 'Products retrieved successfully!',
                'data' => $products
            ], 201); // Status code 201 for successful data retrieval

        } catch (\Exception $e) {
            // Handle any errors
            return response()->json([
                'message' => 'Something went wrong!',
                'error' => $e->getMessage()
            ], 500); // Status code 500 for server error
        }
    }
    public function getHotProducts()
    {
        try {
            // Retrieve hot products and order by id in descending order
            $products = Product::where('hotProduct', operator: 1)->take(3)->get();

            // Check if the products collection is empty
            if ($products->isEmpty()) {
                return response()->json([
                    'message' => 'No record found!',
                    'data' => []
                ], 200); // Status code 200 for no content
            }

            return response()->json([
                'message' => 'Hot products retrieved successfully!',
                'data' => $products
            ], 201); // Status code 201 for successful data retrieval

        } catch (\Exception $e) {
            // Handle any errors
            return response()->json([
                'message' => 'Something went wrong!',
                'error' => $e->getMessage()
            ], 500); // Status code 500 for server error
        }
    }
    public function getProductByID($id)
    {
        try {
            // Retrieve the product
            $product = Product::find($id);

            // Check if the product exists
            if (!$product) {
                return response()->json([
                    'message' => 'Product not found!',
                    'data' => null
                ], 404); // Status code 404 for not found
            }

            // If the product is found
            return response()->json([
                'message' => 'Product retrieved successfully!',
                'data' => $product
            ], 200); // Status code 200 for successful retrieval

        } catch (\Exception $e) {
            // Handle any errors
            return response()->json([
                'message' => 'Something went wrong!',
                'error' => $e->getMessage()
            ], 500); // Status code 500 for server error
        }

    }
    public function getProductByCategoryID($id)
    {
        try {
            // Retrieve the product bu category id
            $product = Product::where('categoryID', $id)->orderBy('created_at', 'desc')->get();

            // Check if the product exists
            if (!$product) {
                return response()->json([
                    'message' => 'Product not found!',
                    'data' => null
                ], 404); // Status code 404 for not found
            }

            // If the product is found
            return response()->json([
                'message' => 'Product retrieved successfully!',
                'data' => $product
            ], 200); // Status code 200 for successful retrieval

        } catch (\Exception $e) {
            // Handle any errors
            return response()->json([
                'message' => 'Something went wrong!',
                'error' => $e->getMessage()
            ], 500); // Status code 500 for server error
        }

    }
    public function addProduct(Request $request)
    {
        try {
            // Validate the incoming request data
            $validatedData = $request->validate([
                'title' => 'nullable|string|max:255',
                'categoryID' => 'nullable|exists:categories,id', // Ensure category exists
                'displayedDescription' => 'nullable|string',
                'exteriorDesignDescription' => 'nullable|string',
                'amenitiesDescription' => 'nullable|string',
                'interiorDesignDescription' => 'nullable|string',
                'toysAndTendersDescription' => 'nullable|string',
                'imageUpload' => 'nullable|array',
                'imageUpload.*' => 'mimes:png,jpg,jpeg|max:10000',

                'price' => 'nullable|string',
                'currency_type' => 'nullable|string',
                'guests' => 'nullable|integer',
                'cabins' => 'nullable|integer',
                'crew' => 'nullable|integer',
                'year' => 'nullable|integer',

                'length' => 'nullable|string|max:255',
                'beam' => 'nullable|string|max:255',
                'draft' => 'nullable|string|max:255',
                'cruisingSpeed' => 'nullable|string|max:255',
                'builder' => 'nullable|string|max:255',
                'navalArchitect' => 'nullable|string|max:255',
                'exteriorDesigner' => 'nullable|string|max:255',
                'interiorDesigner' => 'nullable|string|max:255',
                'hullMaterial' => 'nullable|string|max:255',
                'superstructureMaterial' => 'nullable|string|max:255',
                'grossTonnage' => 'nullable|integer',
                'deckMaterial' => 'nullable|string|max:255',
                'hotProduct' => 'nullable|integer',
            ]);

            // Handle the image upload if provided
            $imagePaths = [];
            if ($request->hasFile('imageUpload')) {
                foreach ($request->file('imageUpload') as $file) {
                    $fileName = time() . '_' . $file->getClientOriginalName();
                    $destinationPath = public_path('assets/images/product');
                    $file->move($destinationPath, $fileName);
                    $imagePaths[] = env('BASE_URL') . 'assets/images/product/' . $fileName;
                }
            }

            // Join the image paths into a comma-separated string
            $imagePathsString = implode(',', $imagePaths);

            // Create a new product using the validated data
            $product = Product::create([
                'title' => $validatedData['title'] ?? null,
                'categoryID' => $validatedData['categoryID'] ?? null,
                'displayedDescription' => $validatedData['displayedDescription'] ?? null,
                'exteriorDesignDescription' => $validatedData['exteriorDesignDescription'] ?? null,
                'amenitiesDescription' => $validatedData['amenitiesDescription'] ?? null,
                'interiorDesignDescription' => $validatedData['interiorDesignDescription'] ?? null,
                'toysAndTendersDescription' => $validatedData['toysAndTendersDescription'] ?? null,
                'imageURL' => $imagePathsString ?? null,
                'price' => $validatedData['price'] ?? null,
                'currency_type' => $validatedData['currency_type'] ?? null,
                'guests' => $validatedData['guests'] ?? null,
                'cabins' => $validatedData['cabins'] ?? null,
                'crew' => $validatedData['crew'] ?? null,
                'year' => $validatedData['year'] ?? null,

                'length' => $validatedData['length'] ?? null,
                'beam' => $validatedData['beam'] ?? null,
                'draft' => $validatedData['draft'] ?? null,
                'cruisingSpeed' => $validatedData['cruisingSpeed'] ?? null,
                'builder' => $validatedData['builder'] ?? null,
                'navalArchitect' => $validatedData['navalArchitect'] ?? null,
                'exteriorDesigner' => $validatedData['exteriorDesigner'] ?? null,
                'interiorDesigner' => $validatedData['interiorDesigner'] ?? null,
                'hullMaterial' => $validatedData['hullMaterial'] ?? null,
                'superstructureMaterial' => $validatedData['superstructureMaterial'] ?? null,
                'grossTonnage' => $validatedData['grossTonnage'] ?? null,
                'deckMaterial' => $validatedData['deckMaterial'] ?? null,
                'hotProduct' => intval($validatedData['hotProduct']) ?? null,
            ]);

            // Return a success response
            return response()->json([
                'message' => 'Product created successfully!',
                'data' => $product
            ], 201); // Status code 201 for created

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
    public function editProduct(Request $request, $id)
    {
        try {
            $data = $request->all();
            // Decode deletedImages to ensure it's an array
            $deletedImages = isset($data['deletedImages']) ? json_decode($data['deletedImages'], true) : [];
            // Validate the incoming request data
            $validatedData = $request->validate([
                'title' => 'nullable|string|max:255',
                'categoryID' => 'nullable|exists:categories,id', // Ensure category exists
                'displayedDescription' => 'nullable|string',
                'exteriorDesignDescription' => 'nullable|string',
                'amenitiesDescription' => 'nullable|string',
                'interiorDesignDescription' => 'nullable|string',
                'toysAndTendersDescription' => 'nullable|string',
                'imageUpload' => 'nullable|array',
                'imageUpload.*' => 'mimes:png,jpg,jpeg|max:10000 |nullable',
                'price' => 'nullable|string',
                'currency_type' => 'nullable|string',
                'guests' => 'nullable|integer',
                'cabins' => 'nullable|integer',
                'crew' => 'nullable|integer',
                'year' => 'nullable|integer',

                'length' => 'nullable|string|max:255',
                'beam' => 'nullable|string|max:255',
                'draft' => 'nullable|string|max:255',
                'cruisingSpeed' => 'nullable|string|max:255',
                'builder' => 'nullable|string|max:255',
                'navalArchitect' => 'nullable|string|max:255',
                'exteriorDesigner' => 'nullable|string|max:255',
                'interiorDesigner' => 'nullable|string|max:255',
                'hullMaterial' => 'nullable|string|max:255',
                'superstructureMaterial' => 'nullable|string|max:255',
                'grossTonnage' => 'nullable|integer',
                'deckMaterial' => 'nullable|string|max:255',
                'hotProduct' => 'nullable|integer',
            ]);

            // Handle deleted images if provided
            if (!is_array($deletedImages)) {
                throw new \Exception("Invalid deletedImages format");
            }

            // Remove files from the system if deletedImages is provided
            foreach ($deletedImages as $fileName) {
                $filePath = public_path('assets/images/product/' . $fileName);
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }
            // Handle the image upload if provided
            $imagePaths = [];
            if ($request->hasFile('imageUpload')) {
                foreach ($request->file('imageUpload') as $file) {
                    $fileName = time() . '_' . $file->getClientOriginalName();
                    $destinationPath = public_path('assets/images/product');
                    $file->move($destinationPath, $fileName);
                    $imagePaths[] = env('BASE_URL') . 'assets/images/product/' . $fileName;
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

            $product = Product::findOrFail($id);
            $product->update([
                'title' => $validatedData['title'] ?? null,
                'categoryID' => $validatedData['categoryID'] ?? null,
                'displayedDescription' => $validatedData['displayedDescription'] ?? null,
                'exteriorDesignDescription' => $validatedData['exteriorDesignDescription'] ?? null,
                'amenitiesDescription' => $validatedData['amenitiesDescription'] ?? null,
                'interiorDesignDescription' => $validatedData['interiorDesignDescription'] ?? null,
                'toysAndTendersDescription' => $validatedData['toysAndTendersDescription'] ?? null,
                'imageURL' => $imagePathsString ?? null,

                'price' => $validatedData['price'] ?? null,
                'currency_type' => $validatedData['currency_type'] ?? null,
                'guests' => $validatedData['guests'] ?? null,
                'cabins' => $validatedData['cabins'] ?? null,
                'crew' => $validatedData['crew'] ?? null,
                'year' => $validatedData['year'] ?? null,

                'length' => $validatedData['length'] ?? null,
                'beam' => $validatedData['beam'] ?? null,
                'draft' => $validatedData['draft'] ?? null,
                'cruisingSpeed' => $validatedData['cruisingSpeed'] ?? null,
                'builder' => $validatedData['builder'] ?? null,
                'navalArchitect' => $validatedData['navalArchitect'] ?? null,
                'exteriorDesigner' => $validatedData['exteriorDesigner'] ?? null,
                'interiorDesigner' => $validatedData['interiorDesigner'] ?? null,
                'hullMaterial' => $validatedData['hullMaterial'] ?? null,
                'superstructureMaterial' => $validatedData['superstructureMaterial'] ?? null,
                'grossTonnage' => $validatedData['grossTonnage'] ?? null,
                'deckMaterial' => $validatedData['deckMaterial'] ?? null,
                'hotProduct' => intval($validatedData['hotProduct']),
            ]);

            // Return a success response
            return response()->json([
                'message' => 'Product updated successfully!',
                'data' => $product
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
    public function deleteProduct($id)
    {
        try {
            // Find the product by ID, if not found it will throw an exception
            $product = Product::findOrFail($id);

            // Delete the product
            $product->delete();

            // Return a success response
            return response()->json([
                'message' => 'Product deleted successfully!',
                'status' => 'success'
            ], 200); // 200 status code for success

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // Handle the case where the category is not found
            return response()->json([
                'message' => 'Product not found!',
                'status' => 'error'
            ], 404); // 404 status code for not found

        } catch (\Exception $e) {
            // Handle any other errors
            return response()->json([
                'message' => 'Something went wrong while deleting the product!',
                'error' => $e->getMessage(),
                'status' => 'error'
            ], 500); // 500 status code for server error
        }
    }
}
