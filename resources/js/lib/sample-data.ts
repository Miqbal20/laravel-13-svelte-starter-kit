/**
 * Static sample data for the dashboard. Nothing here comes from the database:
 * replace these exports with page props once the real data exists.
 */
import type { MessageKey } from '@/lib/i18n';

export type ProjectStatus =
    | 'On track'
    | 'In progress'
    | 'Planning'
    | 'Completed';

export type Project = {
    id: number;
    name: string;
    category: string;
    status: ProjectStatus;
    progress: number;
    due: string;
    owner: string;
    team: string[];
};

export const metrics: {
    label: MessageKey;
    hint: MessageKey;
    value: string;
    trend: string;
    icon: 'projects' | 'tasks' | 'members' | 'rate';
}[] = [
    {
        label: 'metric.projects',
        hint: 'metric.lastMonth',
        value: '24',
        trend: '↑ 12.5%',
        icon: 'projects',
    },
    {
        label: 'metric.tasks',
        hint: 'metric.lastMonth',
        value: '18',
        trend: '↑ 8.2%',
        icon: 'tasks',
    },
    {
        label: 'metric.members',
        hint: 'metric.acrossProjects',
        value: '12',
        trend: '↑ 2',
        icon: 'members',
    },
    {
        label: 'metric.completion',
        hint: 'metric.lastMonth',
        value: '86%',
        trend: '↑ 4.3%',
        icon: 'rate',
    },
];

/** Activity per day, Monday first. */
export const weeklyActivity = [43, 62, 52, 78, 66, 90, 72];

export const activities: {
    id: number;
    person: string;
    action: MessageKey;
    subject: string;
    ago: MessageKey;
    icon: string;
    tone: string;
}[] = [
    {
        id: 1,
        person: 'Alex Kim',
        action: 'activity.completedTask',
        subject: 'Website redesign · Homepage review',
        ago: 'activity.minutesAgo',
        icon: '✓',
        tone: 'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-400',
    },
    {
        id: 2,
        person: 'Morgan Lee',
        action: 'activity.createdProject',
        subject: 'Mobile app planning',
        ago: 'activity.hourAgo',
        icon: '＋',
        tone: 'bg-sky-50 text-sky-600 dark:bg-sky-500/15 dark:text-sky-400',
    },
    {
        id: 3,
        person: 'Jordan Davis',
        action: 'activity.updatedMilestone',
        subject: 'Q4 product launch',
        ago: 'activity.hoursAgo',
        icon: '↗',
        tone: 'bg-amber-50 text-amber-600 dark:bg-amber-500/15 dark:text-amber-400',
    },
    {
        id: 4,
        person: 'Taylor Reed',
        action: 'activity.leftComment',
        subject: 'Brand identity · Moodboard',
        ago: 'activity.yesterday',
        icon: '☆',
        tone: 'bg-rose-50 text-rose-600 dark:bg-rose-500/15 dark:text-rose-400',
    },
];

export const projects: Project[] = [
    {
        id: 1,
        name: 'Website redesign',
        category: 'Design & development',
        status: 'On track',
        progress: 75,
        due: '2027-01-12',
        owner: 'Jordan Davis',
        team: ['JD', 'AK', 'ML'],
    },
    {
        id: 2,
        name: 'Mobile app planning',
        category: 'Product strategy',
        status: 'In progress',
        progress: 42,
        due: '2027-01-20',
        owner: 'Morgan Lee',
        team: ['TR', 'SK'],
    },
    {
        id: 3,
        name: 'Q4 product launch',
        category: 'Marketing & release',
        status: 'Planning',
        progress: 18,
        due: '2027-02-03',
        owner: 'Alex Kim',
        team: ['JD', 'AK'],
    },
    {
        id: 4,
        name: 'Brand identity',
        category: 'Visual design system',
        status: 'Completed',
        progress: 100,
        due: '2026-12-18',
        owner: 'Taylor Reed',
        team: ['TR', 'SK'],
    },
    {
        id: 5,
        name: 'Customer portal',
        category: 'Design & development',
        status: 'In progress',
        progress: 30,
        due: '2027-02-05',
        owner: 'Jordan Davis',
        team: ['JD', 'ML'],
    },
    {
        id: 6,
        name: 'Billing revamp',
        category: 'Product strategy',
        status: 'In progress',
        progress: 37,
        due: '2027-03-06',
        owner: 'Morgan Lee',
        team: ['ML', 'AK'],
    },
    {
        id: 7,
        name: 'Help center content',
        category: 'Marketing & release',
        status: 'In progress',
        progress: 44,
        due: '2027-04-07',
        owner: 'Alex Kim',
        team: ['AK', 'TR'],
    },
    {
        id: 8,
        name: 'Analytics pipeline',
        category: 'Data',
        status: 'In progress',
        progress: 51,
        due: '2027-02-08',
        owner: 'Taylor Reed',
        team: ['TR', 'SK'],
    },
    {
        id: 9,
        name: 'Design tokens',
        category: 'Visual design system',
        status: 'In progress',
        progress: 58,
        due: '2027-03-09',
        owner: 'Sam Khan',
        team: ['SK', 'JD'],
    },
    {
        id: 10,
        name: 'Onboarding emails',
        category: 'Marketing & release',
        status: 'In progress',
        progress: 65,
        due: '2027-04-10',
        owner: 'Jordan Davis',
        team: ['JD', 'ML'],
    },
    {
        id: 11,
        name: 'Search upgrade',
        category: 'Design & development',
        status: 'In progress',
        progress: 72,
        due: '2027-02-11',
        owner: 'Morgan Lee',
        team: ['ML', 'AK'],
    },
    {
        id: 12,
        name: 'Partner program',
        category: 'Product strategy',
        status: 'Planning',
        progress: 10,
        due: '2027-03-12',
        owner: 'Alex Kim',
        team: ['AK', 'TR'],
    },
    {
        id: 13,
        name: 'Landing page refresh',
        category: 'Marketing & release',
        status: 'Completed',
        progress: 100,
        due: '2026-09-11',
        owner: 'Taylor Reed',
        team: ['TR', 'SK'],
    },
    {
        id: 14,
        name: 'Security review',
        category: 'Operations',
        status: 'Completed',
        progress: 100,
        due: '2026-10-12',
        owner: 'Sam Khan',
        team: ['SK', 'JD'],
    },
    {
        id: 15,
        name: 'Team directory',
        category: 'Design & development',
        status: 'Completed',
        progress: 100,
        due: '2026-11-13',
        owner: 'Jordan Davis',
        team: ['JD', 'ML'],
    },
    {
        id: 16,
        name: 'Release checklist',
        category: 'Operations',
        status: 'Completed',
        progress: 100,
        due: '2026-01-14',
        owner: 'Morgan Lee',
        team: ['ML', 'AK'],
    },
    {
        id: 17,
        name: 'Support inbox',
        category: 'Operations',
        status: 'Completed',
        progress: 100,
        due: '2026-02-15',
        owner: 'Alex Kim',
        team: ['AK', 'TR'],
    },
    {
        id: 18,
        name: 'Pricing study',
        category: 'Product strategy',
        status: 'Completed',
        progress: 100,
        due: '2026-03-16',
        owner: 'Taylor Reed',
        team: ['TR', 'SK'],
    },
    {
        id: 19,
        name: 'Icon library',
        category: 'Visual design system',
        status: 'Completed',
        progress: 100,
        due: '2026-04-17',
        owner: 'Sam Khan',
        team: ['SK', 'JD'],
    },
    {
        id: 20,
        name: 'Status page',
        category: 'Operations',
        status: 'Completed',
        progress: 100,
        due: '2026-05-18',
        owner: 'Jordan Davis',
        team: ['JD', 'ML'],
    },
    {
        id: 21,
        name: 'Data cleanup',
        category: 'Data',
        status: 'Completed',
        progress: 100,
        due: '2026-06-19',
        owner: 'Morgan Lee',
        team: ['ML', 'AK'],
    },
    {
        id: 22,
        name: 'Newsletter launch',
        category: 'Marketing & release',
        status: 'Completed',
        progress: 100,
        due: '2026-07-20',
        owner: 'Alex Kim',
        team: ['AK', 'TR'],
    },
    {
        id: 23,
        name: 'Access audit',
        category: 'Operations',
        status: 'Completed',
        progress: 100,
        due: '2026-08-21',
        owner: 'Taylor Reed',
        team: ['TR', 'SK'],
    },
    {
        id: 24,
        name: 'Style guide',
        category: 'Visual design system',
        status: 'Completed',
        progress: 100,
        due: '2026-09-22',
        owner: 'Sam Khan',
        team: ['SK', 'JD'],
    },
];
