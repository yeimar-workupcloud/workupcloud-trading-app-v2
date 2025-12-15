# Copilot Domain

## Overview

The Copilot domain handles all AI-powered trading assistant functionality, including:

- **Conversational AI Chat** - Natural language interaction with the trading copilot
- **Trading Agents** - Automated AI agents for market research, trading strategies, and risk management
- **Structured Commands** - Fast execution of predefined actions (deep analysis, portfolio summary, market scan)
- **Tool Integration** - Integration with insights generation, price quotes, and market data

## Structure

```
Domains/Copilot/
├── Actions/                    # Business logic and use cases
│   ├── CreateAgentAction.php
│   ├── CreateConversationAction.php
│   ├── DeleteAgentAction.php
│   ├── DeleteConversationAction.php
│   ├── ExecuteAgentAction.php      # Execute trading agents
│   ├── ExecuteCommandAction.php    # Execute structured commands
│   ├── GetAgentAction.php
│   ├── GetOrCreateConversationAction.php
│   ├── ListAgentsAction.php
│   ├── ListConversationsAction.php
│   ├── ListMessagesAction.php
│   ├── ProcessMessageAction.php    # AI-powered message processing
│   ├── SendMessageAction.php
│   ├── StreamMessageAction.php     # SSE streaming responses
│   ├── ToggleAgentStatusAction.php
│   └── UpdateAgentAction.php
├── Contracts/                  # Interfaces
│   ├── AgentExecutorInterface.php
│   └── AgentPayloadRules.php
├── Data/                       # Data Transfer Objects (DTOs)
│   ├── AgentData.php
│   ├── CommandResultData.php
│   ├── ConversationData.php
│   ├── CreateAgentData.php
│   ├── CreateAgentResultData.php
│   ├── CreateConversationData.php
│   ├── CreateMessageData.php
│   ├── ExecuteAgentResultData.php
│   ├── MessageData.php
│   └── UpdateAgentData.php
├── Docs/                       # Swagger/OpenAPI documentation
├── Enums/
│   └── AgentType.php           # Agent type enumeration
├── Http/
│   ├── Controllers/
│   │   ├── CopilotAgentController.php
│   │   ├── CopilotCapabilityController.php
│   │   ├── CopilotCommandController.php
│   │   ├── CopilotConversationController.php
│   │   └── CopilotMessageController.php
│   ├── Requests/
│   │   ├── ExecuteCopilotCommandRequest.php
│   │   ├── StoreCopilotAgentRequest.php
│   │   ├── StoreCopilotMessageRequest.php
│   │   ├── TriggerAgentRequest.php
│   │   └── UpdateCopilotAgentRequest.php
│   └── Resources/
│       ├── CopilotAgentResource.php
│       ├── ConversationResource.php
│       └── MessageResource.php
├── Jobs/
│   └── RunAgentJob.php         # Queue job for async agent execution
├── Models/
│   ├── Agent.php
│   ├── AgentConfiguration.php
│   ├── AgentLog.php
│   ├── Conversation.php
│   └── Message.php
├── Services/
│   ├── AgentExecutorFactory.php
│   └── Executors/
│       ├── CryptoTradingExecutor.php
│       ├── MarketResearchExecutor.php
│       └── RiskGuardianExecutor.php
└── Validation/
    ├── MarketResearchRules.php
    └── StrategyTraderRules.php
```

## API Endpoints

### Conversations

| Method | Endpoint                             | Description                    |
|--------|--------------------------------------|--------------------------------|
| GET    | `/api/v1/copilot/conversations`      | List user's conversations      |
| GET    | `/api/v1/copilot/conversations/{id}` | Get conversation with messages |
| DELETE | `/api/v1/copilot/conversations/{id}` | Delete a conversation          |

### Messages

| Method | Endpoint                   | Description                   |
|--------|----------------------------|-------------------------------|
| POST   | `/api/v1/copilot/messages` | Send a message to the copilot |

### Commands

| Method | Endpoint                   | Description                  |
|--------|----------------------------|------------------------------|
| POST   | `/api/v1/copilot/commands` | Execute a structured command |

Available commands:

- `deep_analysis` - Generate deep analysis for a ticker
- `summarize_portfolio` - Summarize user's watchlists/portfolio
- `market_scan` - Scan market for opportunities

### Agents

| Method | Endpoint                              | Description                        |
|--------|---------------------------------------|------------------------------------|
| GET    | `/api/v1/copilot/agents`              | List user's trading agents         |
| POST   | `/api/v1/copilot/agents`              | Create a new agent                 |
| GET    | `/api/v1/copilot/agents/{id}`         | Get agent details                  |
| PUT    | `/api/v1/copilot/agents/{id}`         | Update an agent                    |
| DELETE | `/api/v1/copilot/agents/{id}`         | Delete an agent                    |
| POST   | `/api/v1/copilot/agents/{id}/toggle`  | Toggle agent status (pause/resume) |
| POST   | `/api/v1/copilot/agents/{id}/execute` | Execute/trigger an agent           |
| GET    | `/api/v1/copilot/agents/{id}/logs`    | Get agent execution logs           |

### Capabilities

| Method | Endpoint                       | Description                                  |
|--------|--------------------------------|----------------------------------------------|
| GET    | `/api/v1/copilot/capabilities` | Get copilot capabilities and available tools |

## Agent Types

| Type                | Description                                 |
|---------------------|---------------------------------------------|
| `market_researcher` | Generates deep market research and insights |
| `strategy_trader`   | Executes trading strategies                 |
| `risk_guardian`     | Monitors and manages portfolio risk         |
| `scalper`           | Fast, short-term trading strategy           |
| `swing`             | Swing trading strategy                      |
| `trend`             | Trend following strategy                    |
| `mean_reversion`    | Mean reversion strategy                     |
| `momentum`          | Momentum-based trading                      |
| `arbitrage`         | Arbitrage opportunities                     |
| `custom`            | Custom user-defined strategy                |

## Usage Examples

### Send a Message

```bash
curl -X POST /api/v1/copilot/messages \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "message": "Analyze AAPL stock",
    "ticker": "AAPL",
    "model": "gpt-4o"
  }'
```

### Execute a Command

```bash
curl -X POST /api/v1/copilot/commands \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "command": "deep_analysis",
    "ticker": "TSLA",
    "parameters": {"focus": "technical"}
  }'
```

### Create a Trading Agent

```bash
curl -X POST /api/v1/copilot/agents \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "My Swing Trader",
    "type": "swing",
    "risk_level": "medium",
    "initial_capital": 10000,
    "tickers": ["AAPL", "GOOGL", "MSFT"],
    "is_dry_run": true
  }'
```

### Execute an Agent

```bash
curl -X POST /api/v1/copilot/agents/{id}/execute \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "symbol": "AAPL",
    "async": false
  }'
```

## Streaming Support

The messages endpoint supports Server-Sent Events (SSE) for streaming responses:

```bash
curl -X POST /api/v1/copilot/messages \
  -H "Authorization: Bearer {token}" \
  -H "Accept: text/event-stream" \
  -d '{"message": "Explain the current market conditions", "stream": true}'
```

Events:

- `start` - Connection established
- `token` - Token/chunk of the response
- `stop` - Stream completed with full message
- `error` - Error occurred during streaming

## Tests

All tests are located in `tests/Domains/Copilot/Feature/`:

```bash
# Run all Copilot tests
php artisan test --filter="Copilot"

# Run specific test file
php artisan test tests/Domains/Copilot/Feature/CopilotAgentTest.php
```

**Current status: 44 tests passing ✅**
