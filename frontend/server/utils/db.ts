import fs from 'node:fs'
import path from 'node:path'
import crypto from 'node:crypto'
import { syncSnapshotToMySql } from './mysql'
import type {
  User,
  InvitationTemplate,
  InvitationEvent,
  Guest
} from '~/types/invitation'

export interface StoredUser extends User {
  passwordHash: string
}

export interface DatabaseSchema {
  users: StoredUser[]
  templates: InvitationTemplate[]
  events: InvitationEvent[]
  guests: Guest[]
}

const DATA_DIR = path.resolve(process.cwd(), 'server', 'data')
const DB_PATH = path.join(DATA_DIR, 'db.json')

export function hashPassword(password: string): string {
  const salt = process.env.PASSWORD_SALT || 'dg_invitation_salt_2026'
  return crypto.scryptSync(password, salt, 32).toString('hex')
}

export function generateId(prefix = ''): string {
  return `${prefix}${crypto.randomBytes(6).toString('hex')}`
}

export function generateToken(): string {
  return crypto.randomBytes(5).toString('hex')
}

function createSeedData(): DatabaseSchema {
  const now = new Date().toISOString()

  const adminId = 'usr_admin_01'
  const hostId = 'usr_host_01'

  const tplBurgundyId = 'tpl_royal_burgundy_suite'
  const tplRoyalId = 'tpl_khmer_royal'
  const tplMinimalId = 'tpl_modern_minimal'
  const tplFloralId = 'tpl_romantic_floral'

  const demoEventId = 'evt_sokha_dara'

  return {
    users: [
      {
        id: adminId,
        name: 'DG Admin',
        email: 'admin@dg.com',
        phone: '012 888 999',
        role: 'admin',
        passwordHash: hashPassword('admin123'),
        createdAt: now
      },
      {
        id: hostId,
        name: 'Sokha & Dara',
        email: 'user@dg.com',
        phone: '012 345 678',
        role: 'user',
        passwordHash: hashPassword('user123'),
        createdAt: now
      }
    ],
    templates: [
      {
        id: tplBurgundyId,
        name: 'Royal Burgundy Luxury Suite',
        slug: 'royal-burgundy-luxury-suite',
        category: 'Wedding',
        layoutKey: 'khmer-royal',
        description: 'Full 11-section luxury burgundy & royal gold wedding suite with couple hero, love story, attire guide, wedding party, gallery lightbox & floating petals.',
        uiConfig: {
          colors: {
            background: '#4A0711',
            surface: '#FDF9F1',
            primary: '#CBA243',
            accent: '#4A0711',
            text: '#2B1418'
          },
          fonts: {
            heading: 'Playfair Display',
            body: 'Noto Sans Khmer'
          },
          ornamentStyle: 'khmer-gold',
          coverBadgeText: 'WELCOME TO OUR WEDDING',
          ctaButtonText: 'Open Luxury Invitation',
          customHtmlUrl: '/templates/royal-burgundy/index.html',
          thumbnailUrl: '/templates/royal-burgundy/assets/img/hero_couple.webp',
          sections: {
            envelopeIntro: true,
            countdown: true,
            schedule: true,
            googleMap: true,
            rsvp: true,
            khqrGift: true
          }
        },
        isActive: true,
        deletedAt: null,
        createdAt: now,
        updatedAt: now
      },
      {
        id: tplRoyalId,
        name: 'Khmer Royal Gold',
        slug: 'khmer-royal-gold',
        category: 'Wedding',
        layoutKey: 'khmer-royal',
        description: 'Classic warm ivory canvas with royal Khmer gold accents and formal serif typography.',
        uiConfig: {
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
            rsvp: true
          }
        },
        isActive: true,
        deletedAt: null,
        createdAt: now,
        updatedAt: now
      },
      {
        id: tplMinimalId,
        name: 'Modern Minimal Ivory',
        slug: 'modern-minimal-ivory',
        category: 'Wedding',
        layoutKey: 'modern-minimal',
        description: 'Clean editorial layout with deep royal slate tones and modern minimalist framing.',
        uiConfig: {
          colors: {
            background: '#F8FAFC',
            surface: '#FFFFFF',
            primary: '#1D4ED8',
            accent: '#0F172A',
            text: '#0F172A'
          },
          fonts: {
            heading: 'Playfair Display',
            body: 'Plus Jakarta Sans'
          },
          ornamentStyle: 'minimal-line',
          coverBadgeText: 'YOU ARE CORDIALLY INVITED',
          ctaButtonText: 'Open Invitation',
          sections: {
            envelopeIntro: true,
            countdown: true,
            schedule: true,
            googleMap: true,
            rsvp: true
          }
        },
        isActive: true,
        deletedAt: null,
        createdAt: now,
        updatedAt: now
      },
      {
        id: tplFloralId,
        name: 'Romantic Floral Blush',
        slug: 'romantic-floral-blush',
        category: 'Engagement / Birthday',
        layoutKey: 'romantic-floral',
        description: 'Soft rose-blush theme crafted for engagements, garden receptions, and celebrations.',
        uiConfig: {
          colors: {
            background: '#FFF5F7',
            surface: '#FFFFFF',
            primary: '#BE185D',
            accent: '#831843',
            text: '#1F2937'
          },
          fonts: {
            heading: 'Playfair Display',
            body: 'Noto Sans Khmer'
          },
          ornamentStyle: 'floral-blush',
          coverBadgeText: 'SAVE THE DATE • CELEBRATION',
          ctaButtonText: 'View Invitation',
          sections: {
            envelopeIntro: true,
            countdown: true,
            schedule: true,
            googleMap: true,
            rsvp: true
          }
        },
        isActive: true,
        deletedAt: null,
        createdAt: now,
        updatedAt: now
      }
    ],
    events: [
      {
        id: demoEventId,
        userId: hostId,
        templateId: tplRoyalId,
        title: 'ពិធីមង្គលការ សុខា & ដារ៉ា',
        slug: 'sokha-dara-2026',
        eventType: 'Wedding',
        hostLine: 'Sokha & Dara',
        eventDate: '2026-12-27T17:00',
        venueName: 'Grand Ballroom, Koh Pich',
        venueAddress: 'Diamond Island, Tonle Bassac, Phnom Penh',
        mapUrl: 'https://maps.google.com/?q=Koh+Pich+Phnom+Penh',
        greetingText: 'យើងខ្ញុំមានកិត្តិយសសូមគោរពអញ្ជើញ ឯកឧត្តម លោកជំទាវ អ្នកឧកញ៉ា លោក លោកស្រី អ្នកនាងកញ្ញា ចូលរួមជាអធិបតី និងជាភ្ញៀវកិត្តិយស ដើម្បីប្រសិទ្ធពរជ័យ សិរីមង្គល វិបុលសុខ មហាប្រសើរ។',
        messageTemplate: 'សូមគោរពអញ្ជើញ {prefix} {name} ចូលរួមកម្មវិធី {event_title}។ សូមចុចមើលធៀបអញ្ជើញឌីជីថល៖ {invite_url}',
        schedule: [
          { time: '07:00 AM', title: 'ពិធីហែជំនូន (កំណត់) • Groom Procession' },
          { time: '09:30 AM', title: 'ពិធីកាត់សក់បង្កក់សិរី • Hair Cutting Ceremony' },
          { time: '05:00 PM', title: 'ពិធីពិសាភោជនាហារ • Reception Dinner' }
        ],
        status: 'published',
        createdAt: now,
        updatedAt: now
      }
    ],
    guests: [
      {
        id: 'gst_01',
        eventId: demoEventId,
        prefix: 'លោក',
        fullName: 'សុខ ដារ៉ា',
        groupName: 'VIP',
        phone: '012 111 222',
        maxPax: 2,
        inviteToken: 'sokhdara01',
        sendStatus: 'sent',
        sentAt: now,
        openedAt: now,
        openCount: 3,
        rsvp: {
          attendance: 'attending',
          guestsCount: 2,
          wishMessage: 'សូមជូនពរគូស្វាមីភរិយាថ្មី ជួបតែសេចក្តីសុខ និងសុភមង្គល!',
          respondedAt: now
        },
        createdAt: now,
        updatedAt: now
      },
      {
        id: 'gst_02',
        eventId: demoEventId,
        prefix: 'កញ្ញា',
        fullName: 'ចន្ទ្រា សុវណ្ណ',
        groupName: 'Friends',
        phone: '017 333 444',
        maxPax: 1,
        inviteToken: 'chantrea02',
        sendStatus: 'sent',
        sentAt: now,
        openedAt: now,
        openCount: 1,
        rsvp: null,
        createdAt: now,
        updatedAt: now
      },
      {
        id: 'gst_03',
        eventId: demoEventId,
        prefix: 'Mr.',
        fullName: 'David Kim',
        groupName: 'Colleagues',
        phone: '096 555 666',
        maxPax: 2,
        inviteToken: 'davidkim03',
        sendStatus: 'sent',
        sentAt: now,
        openedAt: null,
        openCount: 0,
        rsvp: null,
        createdAt: now,
        updatedAt: now
      },
      {
        id: 'gst_04',
        eventId: demoEventId,
        prefix: 'លោកស្រី',
        fullName: 'ម៉ាលី ពេជ្រ',
        groupName: 'Family',
        phone: '011 777 888',
        maxPax: 4,
        inviteToken: 'malypech04',
        sendStatus: 'not_sent',
        sentAt: null,
        openedAt: null,
        openCount: 0,
        rsvp: null,
        createdAt: now,
        updatedAt: now
      }
    ]
  }
}

export function readDb(): DatabaseSchema {
  if (!fs.existsSync(DATA_DIR)) {
    fs.mkdirSync(DATA_DIR, { recursive: true })
  }
  if (!fs.existsSync(DB_PATH)) {
    const seed = createSeedData()
    fs.writeFileSync(DB_PATH, JSON.stringify(seed, null, 2), 'utf-8')
    return seed
  }
  const raw = fs.readFileSync(DB_PATH, 'utf-8')
  const parsed = JSON.parse(raw) as DatabaseSchema
  // Auto-ensure Royal Burgundy Luxury Suite (Template #1) is present
  if (!parsed.templates.some(t => t.id === 'tpl_royal_burgundy_suite')) {
    const seed = createSeedData()
    const burgundy = seed.templates.find(t => t.id === 'tpl_royal_burgundy_suite')
    if (burgundy) {
      parsed.templates.unshift(burgundy)
      writeDb(parsed)
    }
  }
  return parsed
}

export function writeDb(data: DatabaseSchema): void {
  if (!fs.existsSync(DATA_DIR)) {
    fs.mkdirSync(DATA_DIR, { recursive: true })
  }
  fs.writeFileSync(DB_PATH, JSON.stringify(data, null, 2), 'utf-8')
  void syncSnapshotToMySql(data)
}

export function toPublicUser(user: StoredUser): User {
  const { passwordHash: _, ...publicUser } = user
  return publicUser
}
