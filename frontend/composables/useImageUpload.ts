/**
 * Mobile-optimized multi-image upload composable.
 * - Auto-resizes large iOS/Android camera photos (up to 1600px max edge) & compresses to crisp JPEG (~250-450KB)
 *   so 10+ wedding photos upload in seconds over 4G and never hit PHP/Laravel max-size limits.
 * - Uploads cleanly with live progress ("3 / 10") and continues even if a single photo fails.
 */
export function useImageUpload() {
  async function compressImageForMobile(file: File, maxDimension = 1600, quality = 0.84): Promise<File> {
    if (!import.meta.client) return file
    // Skip non-image files (e.g. MP3) or already tiny images (< 350KB)
    if (!file.type.startsWith('image/') || file.size < 350 * 1024) {
      return file
    }

    try {
      const bitmapUrl = URL.createObjectURL(file)
      const img = await new Promise<HTMLImageElement>((resolve, reject) => {
        const el = new Image()
        el.onload = () => resolve(el)
        el.onerror = () => reject(new Error('Image decode failed'))
        el.src = bitmapUrl
      })
      URL.revokeObjectURL(bitmapUrl)

      let { width, height } = img
      if (width > maxDimension || height > maxDimension) {
        if (width >= height) {
          height = Math.round((height * maxDimension) / width)
          width = maxDimension
        } else {
          width = Math.round((width * maxDimension) / height)
          height = maxDimension
        }
      }

      const canvas = document.createElement('canvas')
      canvas.width = width
      canvas.height = height
      const ctx = canvas.getContext('2d')
      if (!ctx) return file

      ctx.drawImage(img, 0, 0, width, height)

      const blob = await new Promise<Blob | null>(resolve =>
        canvas.toBlob(resolve, 'image/jpeg', quality)
      )
      if (!blob || blob.size >= file.size) return file

      const safeName = file.name.replace(/\.[^.]+$/, '') + '.jpg'
      return new File([blob], safeName, { type: 'image/jpeg', lastModified: Date.now() })
    } catch {
      // Fallback to raw file if browser cannot decode via canvas
      return file
    }
  }

  async function uploadMultipleImages(
    files: File[],
    onProgress?: (current: number, total: number) => void
  ): Promise<{ urls: string[]; failedCount: number; lastError: string }> {
    const urls: string[] = []
    let failedCount = 0
    let lastError = ''

    for (let i = 0; i < files.length; i++) {
      onProgress?.(i + 1, files.length)
      try {
        const readyFile = await compressImageForMobile(files[i])
        const fd = new FormData()
        fd.append('file', readyFile)
        const res = await $fetch<{ url: string }>('/api/upload', {
          method: 'POST',
          body: fd
        })
        if (res?.url) {
          urls.push(res.url)
        } else {
          failedCount++
        }
      } catch (err: any) {
        failedCount++
        lastError = err?.data?.statusMessage || err?.data?.message || 'Photo upload failed.'
      }
    }

    return { urls, failedCount, lastError }
  }

  return {
    compressImageForMobile,
    uploadMultipleImages
  }
}
