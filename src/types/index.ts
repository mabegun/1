// Типы ролей пользователей
export type UserRole = 'ADMIN' | 'DIRECTOR' | 'GIP' | 'EMPLOYEE'

// Статусы проекта
export type ProjectStatus = 'IN_WORK' | 'IN_EXPERTISE' | 'COMPLETED' | 'ARCHIVED'

// Статусы разделов экспертизы
export type ExpertiseSectionStatus = 'UPLOADED_FOR_REVIEW' | 'REMARKS_RECEIVED' | 'REMARKS_IN_PROGRESS' | 'ACCEPTED_BY_EXPERT'

// Статусы изысканий
export type InvestigationStatus = 'NOT_STARTED' | 'IN_PROGRESS' | 'COMPLETED'

// Типы блоков вводной информации
export type IntroBlockType = 'TEXT' | 'FILE'

// Интерфейсы для пользователей
export interface User {
  id: string
  email: string
  name: string
  role: UserRole
  avatar?: string | null
  phone?: string | null
  position?: string | null
  department?: string | null
  isActive: boolean
  createdAt: string
  updatedAt: string
  archivedAt?: string | null
  archiveReason?: string | null
}

// Интерфейс для проекта
export interface Project {
  id: string
  name: string
  code?: string | null
  description?: string | null
  address?: string | null
  status: ProjectStatus
  clientName?: string | null
  clientInfo?: string | null
  startDate?: string | null
  endDate?: string | null
  createdAt: string
  updatedAt: string
  gipId?: string | null
  gip?: User | null
  archivedAt?: string | null
  archiveReason?: string | null
  positiveConclusionFile?: string | null
  positiveConclusionName?: string | null
  contactPersons?: ContactPerson[]
  projectSections?: ProjectSection[]
  introBlocks?: IntroBlock[]
  investigations?: ProjectInvestigation[]
  expertises?: ProjectExpertise[]
}

// Контактное лицо
export interface ContactPerson {
  id: string
  projectId: string
  name: string
  position?: string | null
  company?: string | null
  phone?: string | null
  email?: string | null
  notes?: string | null
  createdAt: string
  updatedAt: string
}

// Раздел проектирования (настраиваемый)
export interface DesignSection {
  id: string
  name: string
  code: string
  description?: string | null
  order: number
  isActive: boolean
  createdAt: string
  updatedAt: string
}

// Раздел проекта (назначение)
export interface ProjectSection {
  id: string
  projectId: string
  sectionId: string
  expertiseStatus?: ExpertiseSectionStatus | null
  createdAt: string
  updatedAt: string
  section?: DesignSection
  assignees?: ProjectSectionAssignee[]
  remarks?: ExpertiseRemark[]
}

// Назначенный сотрудник на раздел
export interface ProjectSectionAssignee {
  id: string
  projectSectionId: string
  userId: string
  role?: string | null
  createdAt: string
  user?: User
}

// Блок вводной информации
export interface IntroBlock {
  id: string
  projectId: string
  type: IntroBlockType
  title: string
  content?: string | null
  fileName?: string | null
  filePath?: string | null
  order: number
  createdAt: string
  updatedAt: string
  comments?: IntroComment[]
}

// Комментарий к блоку вводной информации
export interface IntroComment {
  id: string
  introBlockId: string
  authorId: string
  content: string
  createdAt: string
  updatedAt: string
  author?: User
}

// Стандартное изыскание
export interface StandardInvestigation {
  id: string
  name: string
  code: string
  description?: string | null
  order: number
  isActive: boolean
  createdAt: string
  updatedAt: string
}

// Изыскание проекта
export interface ProjectInvestigation {
  id: string
  projectId: string
  standardInvestigationId?: string | null
  customName?: string | null
  status: InvestigationStatus
  contractorName?: string | null
  contractorContact?: string | null
  contractorPhone?: string | null
  contractorEmail?: string | null
  startDate?: string | null
  endDate?: string | null
  createdAt: string
  updatedAt: string
  standardInvestigation?: StandardInvestigation | null
  files?: InvestigationFile[]
  comments?: InvestigationComment[]
}

// Файл изыскания
export interface InvestigationFile {
  id: string
  projectInvestigationId: string
  name: string
  description?: string | null
  filePath: string
  createdAt: string
}

// Комментарий к изысканию
export interface InvestigationComment {
  id: string
  projectInvestigationId: string
  authorId: string
  content: string
  createdAt: string
  updatedAt: string
  author?: User
}

// Этап экспертизы
export interface ExpertiseStage {
  id: string
  name: string
  code: string
  description?: string | null
  order: number
  isActive: boolean
  createdAt: string
  updatedAt: string
}

// Экспертиза проекта
export interface ProjectExpertise {
  id: string
  projectId: string
  expertiseStageId: string
  expertName?: string | null
  expertContact?: string | null
  expertPhone?: string | null
  expertEmail?: string | null
  startDate?: string | null
  endDate?: string | null
  createdAt: string
  updatedAt: string
  expertiseStage?: ExpertiseStage
  remarks?: ExpertiseRemark[]
  comments?: ExpertiseComment[]
}

// Замечание экспертизы
export interface ExpertiseRemark {
  id: string
  projectExpertiseId: string
  projectSectionId: string
  content?: string | null
  fileName?: string | null
  filePath?: string | null
  isResolved: boolean
  resolvedAt?: string | null
  createdAt: string
  updatedAt: string
  projectSection?: ProjectSection
}

// Комментарий к экспертизе
export interface ExpertiseComment {
  id: string
  projectExpertiseId: string
  authorId: string
  content: string
  createdAt: string
  updatedAt: string
  author?: User
}

// Комментарий к проекту
export interface ProjectComment {
  id: string
  projectId: string
  authorId: string
  content: string
  createdAt: string
  updatedAt: string
  author?: User
}

// Комментарий к сотруднику
export interface EmployeeComment {
  id: string
  employeeId: string
  authorId: string
  content: string
  isPrivate: boolean
  createdAt: string
  updatedAt: string
  employee?: User
  author?: User
}

// Файл в хранилище
export interface FileStorage {
  id: string
  name: string
  mimeType: string
  size: number
  data: string
  createdAt: string
}

// Локальное состояние аутентификации (без NextAuth)
export interface AuthState {
  user: User | null
  isLoading: boolean
}

// Статусы для отображения
export const PROJECT_STATUS_LABELS: Record<ProjectStatus, string> = {
  IN_WORK: 'В работе',
  IN_EXPERTISE: 'В экспертизе',
  COMPLETED: 'Выполнено',
  ARCHIVED: 'Архив'
}

export const EXPERTISE_SECTION_STATUS_LABELS: Record<ExpertiseSectionStatus, string> = {
  UPLOADED_FOR_REVIEW: 'Загружен на проверку',
  REMARKS_RECEIVED: 'Замечания получены',
  REMARKS_IN_PROGRESS: 'Замечания в работе',
  ACCEPTED_BY_EXPERT: 'Принят экспертом'
}

export const INVESTIGATION_STATUS_LABELS: Record<InvestigationStatus, string> = {
  NOT_STARTED: 'Не начато',
  IN_PROGRESS: 'В работе',
  COMPLETED: 'Завершено'
}

export const USER_ROLE_LABELS: Record<UserRole, string> = {
  ADMIN: 'Администратор',
  DIRECTOR: 'Директор',
  GIP: 'ГИП',
  EMPLOYEE: 'Сотрудник'
}

// Цвета для статусов
export const PROJECT_STATUS_COLORS: Record<ProjectStatus, string> = {
  IN_WORK: 'bg-blue-500',
  IN_EXPERTISE: 'bg-yellow-500',
  COMPLETED: 'bg-green-500',
  ARCHIVED: 'bg-gray-500'
}

export const INVESTIGATION_STATUS_COLORS: Record<InvestigationStatus, string> = {
  NOT_STARTED: 'bg-gray-500',
  IN_PROGRESS: 'bg-blue-500',
  COMPLETED: 'bg-green-500'
}

export const EXPERTISE_SECTION_STATUS_COLORS: Record<ExpertiseSectionStatus, string> = {
  UPLOADED_FOR_REVIEW: 'bg-blue-500',
  REMARKS_RECEIVED: 'bg-red-500',
  REMARKS_IN_PROGRESS: 'bg-yellow-500',
  ACCEPTED_BY_EXPERT: 'bg-green-500'
}
