# Tickers MCP Module

This module exposes Ticker related functionality to the Model Context Protocol (MCP) server.

## Tools

### `get-ticker-quote`

Fetches real-time quote data for a stock ticker.

**Input:**
- `symbol` (string, required): The stock ticker symbol (e.g. AAPL).

**Output:**
- Structured JSON object containing:
  - Price data (current, open, close, high, low)
  - Change data (percent, net)
  - Volume
  - Metadata (sector, industry, etc.)
  - HATEOAS `_links` for related API actions.

## Integration

Registered in `App\Mcp\Servers\TypeeServer`.

## Implementation Details

- **Tool Class**: `App\Domains\Tickers\Mcp\Tools\GetTickerQuoteTool`
- **Action**: `App\Domains\Tickers\Actions\UpdateTickerQuoteAction`
- **Resource**: `App\Domains\Tickers\Http\Resources\TickerResource`
- **Input Validation**: Validates symbol format.
- **DTO**: Uses `TickerData` for internal data transfer.

## Usage Example

```json
{
  "name": "get-ticker-quote",
  "arguments": {
    "symbol": "TSLA"
  }
}
```
