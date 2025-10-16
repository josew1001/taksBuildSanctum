import { defineStore } from 'pinia'

export const useTaskStore = defineStore('task', {
  state: () => ({
    currentTaskId: null,
    currentUser: null
  }),
  actions: {
    setTaskContext(taskId, user) {
      this.currentUser = user,
      this.currentTaskId = taskId
    }
  },
  persist: {
    key: 'task-store',                 // check this key in localStorage
    storage: window.localStorage,      // or sessionStorage
    paths: ['currentTaskId', 'currentUserId'],
  },
})