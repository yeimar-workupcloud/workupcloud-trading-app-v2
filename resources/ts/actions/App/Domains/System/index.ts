import Queue from './Queue'
import Settings from './Settings'

const System = {
    Queue: Object.assign(Queue, Queue),
    Settings: Object.assign(Settings, Settings),
}

export default System