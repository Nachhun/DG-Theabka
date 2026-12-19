import fs from 'node:fs'
import path from 'node:path'
import crypto from 'node:crypto'
import { readMultipartFormData, createError } from 'h3'
import { requireUser } from '~/server/utils/auth'

const ALLOWED_TYPES: Record<string, string> = {
  'image/png': '.png',
  'image/jpeg': '.jpg',
  'image/webp': '.webp',
  'audio/mpeg': '.mp3',
  'audio/mp3': '.mp3'
}

const MAX_BYTES = 8 * 1024 * 1024 // 8 MB

export default defineEventHandler(async (event) => {
  requireUser(event)

  const form = await readMultipartFormData(event)
  const file = form?.find(f => f.name === 'file' && f.data?.length)
  if (!file) {
    throw createError({ statusCode: 400, statusMessage: 'No file uploaded.' })
  }

  const ext = ALLOWED_TYPES[file.type || '']
  if (!ext) {
    throw createError({ statusCode: 400, statusMessage: 'Unsupported file type. Allowed: PNG, JPG, WEBP, MP3.' })
  }
  if (file.data.length > MAX_BYTES) {
    throw createError({ statusCode: 400, statusMessage: 'File exceeds 8 MB limit.' })
  }

  const uploadDir = path.resolve(process.cwd(), 'public', 'uploads')
  if (!fs.existsSync(uploadDir)) {
    fs.mkdirSync(uploadDir, { recursive: true })
  }

  const filename = `${Date.now()}-${crypto.randomBytes(5).toString('hex')}${ext}`
  fs.writeFileSync(path.join(uploadDir, filename), file.data)

  return {
    url: `/uploads/${filename}`,
    size: file.data.length,
    type: file.type
  }
})
