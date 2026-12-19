export type UserRole = 'admin' | 'user'

export interface User {
  id: string
  name: string
  email: string
  phone?: string
  role: UserRole
  createdAt: string
}

export interface TemplateUiConfig {
  colors: {
    background: string
    surface: string
    primary: string
    accent: string
    text: string
  }
  fonts: {
    heading: string
    body: string
  }
  ornamentStyle: 'khmer-gold' | 'minimal-line' | 'floral-blush'
  themeStyle?: 'crimson' | 'wine' | 'ivory' | 'ivory-rose-gold' | 'leaf' | 'pastel' | 'ocean-curtain-ribbon' | 'midnight-gala' | 'royal-emerald' | 'turquoise-lovebird'
  coverBadgeText: string
  ctaButtonText: string
  coverEffect?: 'standard' | '3d-door' | 'curtain-ribbon' | 'book-flip' | 'wax-seal' | 'photo-arch' | 'envelope-flap'
  galleryStyle?: 'ornate-frame' | 'polaroid-tape' | 'editorial-grid' | 'masonry-arch' | 'orbit-3d'
  particleEffect?: 'gold-petals' | 'hearts' | 'sakura' | 'sparkles' | 'none'
  doorStyle?: 'royal-gold' | 'angkor-palace' | 'floral-ivory' | 'emerald-velvet' | 'burgundy-silk'
  customHtmlUrl?: string
  thumbnailUrl?: string
  sections: {
    envelopeIntro: boolean
    countdown: boolean
    schedule: boolean
    googleMap: boolean
    rsvp: boolean
    khqrGift?: boolean
    gallery?: boolean
  }
}

export interface InvitationTemplate {
  id: string
  name: string
  slug: string
  category: string
  layoutKey: 'khmer-royal' | 'modern-minimal' | 'romantic-floral'
  description: string
  uiConfig: TemplateUiConfig
  isActive: boolean
  deletedAt: string | null
  createdAt: string
  updatedAt: string
}

export interface EventScheduleItem {
  time: string
  title: string
}

export interface KhqrGiftInfo {
  enabled: boolean
  bankName: string
  accountName: string
  accountNumber: string
  qrImageUrl: string
  note: string
}

export interface PhotoMomentMeta {
  title: string
  caption: string
}

export interface WeddingDetails {
  groomName: string
  brideName: string
  groomFather: string
  groomMother: string
  brideFather: string
  brideMother: string
  ceremonyDateKh: string
  photoMoments?: PhotoMomentMeta[]
}

export interface InvitationEvent {
  id: string
  userId: string
  templateId: string
  title: string
  slug: string
  eventType: string
  hostLine: string
  weddingDetails?: WeddingDetails | null
  eventDate: string
  venueName: string
  venueAddress: string
  mapUrl: string
  greetingText: string
  messageTemplate: string
  schedule: EventScheduleItem[]
  khqrGift?: KhqrGiftInfo
  galleryImages?: string[]
  bgMusicUrl?: string
  telegramBotToken?: string
  telegramChatId?: string
  status: 'draft' | 'published'
  createdAt: string
  updatedAt: string
}

export interface GuestRsvp {
  attendance: 'attending' | 'declined'
  guestsCount: number
  wishMessage: string
  respondedAt: string
}

export interface Guest {
  id: string
  eventId: string
  prefix: string
  fullName: string
  groupName: string
  phone: string
  maxPax: number
  inviteToken: string
  sendStatus: 'not_sent' | 'sent'
  sentAt: string | null
  openedAt: string | null
  openCount: number
  checkedInAt?: string | null
  rsvp: GuestRsvp | null
  createdAt: string
  updatedAt: string
}
