import CopilotConversationController from './CopilotConversationController'
import CopilotMessageController from './CopilotMessageController'
import CopilotCommandController from './CopilotCommandController'
import CopilotCapabilityController from './CopilotCapabilityController'
import CopilotAgentController from './CopilotAgentController'

const Controllers = {
    CopilotConversationController: Object.assign(CopilotConversationController, CopilotConversationController),
    CopilotMessageController: Object.assign(CopilotMessageController, CopilotMessageController),
    CopilotCommandController: Object.assign(CopilotCommandController, CopilotCommandController),
    CopilotCapabilityController: Object.assign(CopilotCapabilityController, CopilotCapabilityController),
    CopilotAgentController: Object.assign(CopilotAgentController, CopilotAgentController),
}

export default Controllers