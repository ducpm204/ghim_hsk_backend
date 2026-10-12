import DashboardController from './DashboardController'
import UserController from './UserController'
import CompanyController from './CompanyController'
import CompanyFileController from './CompanyFileController'
import ProfileController from './ProfileController'
import ChatbotController from './ChatbotController'
import CompanyChatbotController from './CompanyChatbotController'
const Admin = {
    DashboardController: Object.assign(DashboardController, DashboardController),
UserController: Object.assign(UserController, UserController),
CompanyController: Object.assign(CompanyController, CompanyController),
CompanyFileController: Object.assign(CompanyFileController, CompanyFileController),
ProfileController: Object.assign(ProfileController, ProfileController),
ChatbotController: Object.assign(ChatbotController, ChatbotController),
CompanyChatbotController: Object.assign(CompanyChatbotController, CompanyChatbotController),
}

export default Admin