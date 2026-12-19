import type {
  EventScheduleItem,
  InvitationEvent,
  InvitationTemplate,
  TemplateUiConfig
} from '~/types/invitation'

export const VALID_LAYOUT_KEYS: readonly InvitationTemplate['layoutKey'][] = [
  'khmer-royal',
  'modern-minimal',
  'romantic-floral'
]

export const VALID_ORNAMENT_STYLES: readonly TemplateUiConfig['ornamentStyle'][] = [
  'khmer-gold',
  'minimal-line',
  'floral-blush'
]

export const VALID_EVENT_STATUSES: readonly InvitationEvent['status'][] = [
  'draft',
  'published'
]

export const VALID_SEND_STATUSES = ['not_sent', 'sent'] as const

export const DEFAULT_TEMPLATE_UI_CONFIG: TemplateUiConfig = {
  colors: {
    background: '#FAF6F0',
    surface: '#FFFFFF',
    primary: '#B8860B',
    accent: '#7C2D12',
    text: '#1C1917'
  },
  fonts: {
    heading: 'Noto Serif Khmer',
    body: 'Noto Sans Khmer'
  },
  ornamentStyle: 'khmer-gold',
  coverBadgeText: 'សិរីមង្គលអាពាហ៍ពិពាហ៍ • WEDDING INVITATION',
  ctaButtonText: 'បើកធៀបអញ្ជើញ • Open Invitation',
  sections: {
    envelopeIntro: true,
    countdown: true,
    schedule: true,
    googleMap: true,
    rsvp: true,
    khqrGift: true
  }
}

export function isValidEmail(email: string): boolean {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)
}

export function isValidLayoutKey(value: unknown): value is InvitationTemplate['layoutKey'] {
  return typeof value === 'string' && (VALID_LAYOUT_KEYS as readonly string[]).includes(value)
}

export function isValidOrnamentStyle(value: unknown): value is TemplateUiConfig['ornamentStyle'] {
  return typeof value === 'string' && (VALID_ORNAMENT_STYLES as readonly string[]).includes(value)
}

export function isValidEventStatus(value: unknown): value is InvitationEvent['status'] {
  return typeof value === 'string' && (VALID_EVENT_STATUSES as readonly string[]).includes(value)
}

export function isValidSendStatus(value: unknown): value is 'not_sent' | 'sent' {
  return typeof value === 'string' && (VALID_SEND_STATUSES as readonly string[]).includes(value)
}

export function parsePositiveInt(
  value: unknown,
  fallback: number,
  min = 1,
  max = 50
): number {
  const num = Number(value)
  if (!Number.isFinite(num)) {
    return fallback
  }
  const intVal = Math.floor(num)
  return Math.min(max, Math.max(min, intVal))
}

function asRecord(value: unknown): Record<string, unknown> {
  return value && typeof value === 'object' && !Array.isArray(value)
    ? (value as Record<string, unknown>)
    : {}
}

function pickNonEmptyString(value: unknown, fallback: string): string {
  if (typeof value !== 'string') return fallback
  const trimmed = value.trim()
  return trimmed.length > 0 ? trimmed : fallback
}

export function normalizeTemplateUiConfig(
  input: unknown,
  base: TemplateUiConfig = DEFAULT_TEMPLATE_UI_CONFIG
): TemplateUiConfig {
  const raw = asRecord(input)
  const rawColors = asRecord(raw.colors)
  const rawFonts = asRecord(raw.fonts)
  const rawSections = asRecord(raw.sections)

  return {
    colors: {
      background: pickNonEmptyString(rawColors.background, base.colors.background),
      surface: pickNonEmptyString(rawColors.surface, base.colors.surface),
      primary: pickNonEmptyString(rawColors.primary, base.colors.primary),
      accent: pickNonEmptyString(rawColors.accent, base.colors.accent),
      text: pickNonEmptyString(rawColors.text, base.colors.text)
    },
    fonts: {
      heading: pickNonEmptyString(rawFonts.heading, base.fonts.heading),
      body: pickNonEmptyString(rawFonts.body, base.fonts.body)
    },
    ornamentStyle: isValidOrnamentStyle(raw.ornamentStyle)
      ? raw.ornamentStyle
      : base.ornamentStyle,
    coverBadgeText: pickNonEmptyString(raw.coverBadgeText, base.coverBadgeText),
    ctaButtonText: pickNonEmptyString(raw.ctaButtonText, base.ctaButtonText),
    customHtmlUrl: typeof raw.customHtmlUrl === 'string' ? raw.customHtmlUrl.trim() : (base.customHtmlUrl || ''),
    thumbnailUrl: typeof raw.thumbnailUrl === 'string' ? raw.thumbnailUrl.trim() : (base.thumbnailUrl || ''),
    sections: {
      envelopeIntro:
        typeof rawSections.envelopeIntro === 'boolean'
          ? rawSections.envelopeIntro
          : base.sections.envelopeIntro,
      countdown:
        typeof rawSections.countdown === 'boolean'
          ? rawSections.countdown
          : base.sections.countdown,
      schedule:
        typeof rawSections.schedule === 'boolean'
          ? rawSections.schedule
          : base.sections.schedule,
      googleMap:
        typeof rawSections.googleMap === 'boolean'
          ? rawSections.googleMap
          : base.sections.googleMap,
      rsvp:
        typeof rawSections.rsvp === 'boolean'
          ? rawSections.rsvp
          : base.sections.rsvp,
      khqrGift:
        typeof rawSections.khqrGift === 'boolean'
          ? rawSections.khqrGift
          : (base.sections.khqrGift ?? true)
    }
  }
}

export function sanitizeSchedule(input: unknown): EventScheduleItem[] | null {
  if (!Array.isArray(input)) return null
  return input
    .map((item) => {
      const rec = asRecord(item)
      return {
        time: String(rec.time ?? '').trim(),
        title: String(rec.title ?? '').trim()
      }
    })
    .filter(item => item.time.length > 0 || item.title.length > 0)
}
