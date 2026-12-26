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
        team: ['JD', 'AK', 'ML'],
    },
    {
        id: 2,
        name: 'Mobile app planning',
        category: 'Product strategy',
        status: 'In progress',
        progress: 42,
        due: '2027-01-20',
        team: ['TR', 'SK'],
    },
    {
        id: 3,
        name: 'Q4 product launch',
        category: 'Marketing & release',
        status: 'Planning',
        progress: 18,
        due: '2027-02-03',
        team: ['JD', 'AK'],
    },
];
