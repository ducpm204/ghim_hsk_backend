import Auth from './Auth'
import Admin from './Admin'
const Controllers = {
    Auth: Object.assign(Auth, Auth),
Admin: Object.assign(Admin, Admin),
}

export default Controllers