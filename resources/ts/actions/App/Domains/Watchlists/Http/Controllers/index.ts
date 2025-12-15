import WatchlistController from './WatchlistController'
import WatchlistTickerController from './WatchlistTickerController'

const Controllers = {
    WatchlistController: Object.assign(WatchlistController, WatchlistController),
    WatchlistTickerController: Object.assign(WatchlistTickerController, WatchlistTickerController),
}

export default Controllers