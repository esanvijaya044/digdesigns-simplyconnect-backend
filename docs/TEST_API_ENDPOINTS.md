# Test API Endpoints

This document describes API endpoints that are specifically designed for testing purposes. These endpoints should **NOT** be used in production environments.

## Purpose

These test endpoints are created to facilitate early integration testing between frontend and backend components. They provide simplified access to data without requiring authentication, making it easier to validate connectivity and basic data flow during development.

## Available Test Endpoints

### Customer Test Endpoint

**Endpoint:** `GET /api/v1/test/customers`

**Purpose:** Returns a small fixed set of customer data to validate frontend-backend connectivity.

**Authentication:** Not required (for testing simplicity)

**Response Format:**
```json
{
  "message": "Test customers retrieved successfully",
  "customers": [
    {
      "id": 1,
      "name": "Customer Name",
      "contact_person": "Contact Person",
      "phone": "123-456-7890",
      "territory_id": 1,
      "salesperson_id": 1,
      "salesperson": {
        "id": 1,
        "first_name": "John",
        "last_name": "Doe",
        "email": "john.doe@example.com",
        "role": "sales_rep"
      }
    },
    // Additional customer records...
  ]
}
```

## Usage in Frontend

To use this endpoint in the frontend, you can create a dedicated function in your API client:

```typescript
/**
 * Fetches test customer data to validate backend connectivity
 * NOTE: This function is for testing purposes only
 */
export const fetchTestCustomers = async () => {
  try {
    const response = await api.get('/v1/test/customers');
    return response.data;
  } catch (error) {
    console.error('Error fetching test customers:', error);
    throw error;
  }
};
```

## Testing the Endpoint

You can test this endpoint using tools like Postman, curl, or directly from your frontend application:

**Using curl:**
```bash
curl -X GET http://localhost:8000/api/v1/test/customers
```

**Using Postman:**
1. Create a new GET request
2. Enter the URL: `http://localhost:8000/api/v1/test/customers`
3. Send the request

## Security Considerations

These test endpoints intentionally bypass authentication to simplify testing. Therefore:

1. These endpoints should NEVER be deployed to production environments
2. They should be disabled or removed before deployment
3. They should only return non-sensitive data
4. They should be clearly marked as test-only in the code

## Implementation Details

The test endpoints are implemented in the existing controllers but with specific routes that are separate from the main API routes. They are designed to be minimal and focused solely on validating connectivity.