import { initMySql, loadSnapshotFromMySql, syncSnapshotToMySql } from '~/server/utils/mysql'
import { readDb, writeDb } from '~/server/utils/db'

export default defineNitroPlugin(async () => {
  const ok = await initMySql()
  if (ok) {
    // Standard single source of truth: if MySQL already has data, load from MySQL first
    const fromMysql = await loadSnapshotFromMySql()
    if (fromMysql && fromMysql.users.length > 0) {
      writeDb(fromMysql)
      console.log('[DG Invitation] Loaded live data from XAMPP MySQL (dg_invitation).')
    } else {
      const seed = readDb()
      await syncSnapshotToMySql(seed)
      console.log('[DG Invitation] Seeded XAMPP MySQL (dg_invitation) with initial tables.')
    }
  } else {
    console.warn('[DG Invitation] XAMPP MySQL offline — running with local db.json fallback.')
  }
})
