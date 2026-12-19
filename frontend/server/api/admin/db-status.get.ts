import { requireAdmin } from '~/server/utils/auth'
import { getMySqlStatus } from '~/server/utils/mysql'

export default defineEventHandler(async (event) => {
  requireAdmin(event)
  return await getMySqlStatus()
})
