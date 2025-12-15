import Identity from './Identity'
import Tickers from './Tickers'
import Insights from './Insights'
import Watchlists from './Watchlists'
import Alerts from './Alerts'
import News from './News'
import Copilot from './Copilot'
import System from './System'

const Domains = {
    Identity: Object.assign(Identity, Identity),
    Tickers: Object.assign(Tickers, Tickers),
    Insights: Object.assign(Insights, Insights),
    Watchlists: Object.assign(Watchlists, Watchlists),
    Alerts: Object.assign(Alerts, Alerts),
    News: Object.assign(News, News),
    Copilot: Object.assign(Copilot, Copilot),
    System: Object.assign(System, System),
}

export default Domains