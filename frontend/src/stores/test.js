import { defineStore } from 'pinia'

export const useDescription = defineStore('description', {
  state: () => ({
    currentDescription: null
  }),
  actions: {
    setDescription(descript) {
      this.currentDescription = descript
    }
  },
  persist: {
    key: 'description-store',                 // check this key in localStorage
    storage: window.localStorage,      // or sessionStorage
    paths: ['currentDescription'],
  },
})
