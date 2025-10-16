import { createRouter, createWebHistory } from 'vue-router';
import manageTask from '../views/tasks/ManageTask.vue';
import taskDescription from '../views/tasks/TaskDescription.vue';
import HomeView from '../views/HomeView.vue';
import AboutView from '../views/AboutView.vue';

const routes = [
  { 
    path: '/',
    component: HomeView 
  },
  { 
    path: '/about', 
    component: AboutView 
  },
  {
    path: '/task', 
    component: manageTask
  },
  {
    path: '/tasks/taskDescription', 
    component: taskDescription
  },
]


const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  // routes: [],
  routes
})

export default router
