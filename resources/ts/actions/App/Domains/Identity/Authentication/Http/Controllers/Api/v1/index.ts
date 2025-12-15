import SignInController from './SignInController'
import SignUpController from './SignUpController'
import SignOutController from './SignOutController'
import MeController from './MeController'

const v1 = {
    SignInController: Object.assign(SignInController, SignInController),
    SignUpController: Object.assign(SignUpController, SignUpController),
    SignOutController: Object.assign(SignOutController, SignOutController),
    MeController: Object.assign(MeController, MeController),
}

export default v1