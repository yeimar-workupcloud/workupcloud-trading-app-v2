# News Domain Documentation

## Overview
The News domain handles all news-related functionality including fetching, storing, and managing financial news from various sources.

## Architecture

### Models
- `News`: Main news entity with title, content, source, and ticker associations

### Actions
- `ListNewsAction`: Retrieve paginated news list
- `GetNewsAction`: Get specific news item by ID
- `GetGeneralNewsAction`: Fetch general market news
- `GetNewsForTickerAction`: Get news for specific ticker
- `GetNewsForTickersAction`: Get news for multiple tickers
- `TriggerNewsSyncAction`: Initiate news synchronization process
- `ImportNewsBatchAction`: Process batch news import

### Data Transfer Objects
- `NewsData`: Main news data structure
- `IngestNewsData`: Data for news ingestion
- `IngestNewsItemData`: Individual news item data

### Resources
- `NewsResource`: API resource for news serialization

### Integrations
- `GoogleFinanceNewsSource`: Google Finance news integration
- `GoogleNewsNewsSource`: Google News integration

- `GoogleScraperService`: Web scraping service

## API Endpoints
See individual method documentation in the Docs/Api directory.

## Usage Examples

### Fetch News for Ticker
```php
$news = app(GetNewsForTickerAction::class)->execute('AAPL', 7, 50);
```

### Trigger News Sync
```php
$batchId = app(TriggerNewsSyncAction::class)->execute('AAPL', 7, true);
```
