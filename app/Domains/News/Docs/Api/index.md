# GET /api/v1/news

## Description
Retrieve a paginated list of news articles.

## Parameters
- `page` (integer, optional): Page number for pagination (default: 1)
- `per_page` (integer, optional): Items per page (default: 15, max: 100)
- `search` (string, optional): Search term for filtering news
- `ticker` (string, optional): Filter by ticker symbol
- `source` (string, optional): Filter by news source

## Response Format
```json
{
    "success": true,
    "message": "News retrieved successfully",
    "data": [
        {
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
    ],
    "meta": {
        "current_page": 1,
        "per_page": 15,
        "total": 100,
        "last_page": 7
    }
}
```

## Status Codes
- `200`: Success
- `422`: Validation error
- `500`: Server error

## Example Request
```bash
curl -X GET "https://api.example.com/api/v1/news?page=1&per_page=20&ticker=AAPL" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer {token}"
```
