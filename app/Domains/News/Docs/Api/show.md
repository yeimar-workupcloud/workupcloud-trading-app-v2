# GET /api/v1/news/{id}

## Description
Retrieve a specific news article by its ID.

## Parameters
- `id` (string, required): UUID of the news article

## Response Format
```json
{
    "success": true,
    "message": "News retrieved successfully",
    "data": {
        "id": "uuid",
        "title": "string",
        "content": "string",
        "summary": "string",
        "url": "string",
        "source": "string",
        "published_at": "datetime",
        "tickers": ["AAPL", "MSFT"],
        "created_at": "datetime",
        "updated_at": "datetime"
    }
}
```

## Status Codes
- `200`: Success
- `404`: News article not found
- `500`: Server error

## Example Request
```bash
curl -X GET "https://api.example.com/api/v1/news/123e4567-e89b-12d3-a456-426614174000" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer {token}"
```
