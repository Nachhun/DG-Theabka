import { getSessionUser } from '~/server/utils/auth'

export default defineEventHandler((event) => {
  return { user: getSessionUser(event) }
})
