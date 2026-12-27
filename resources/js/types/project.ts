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
    /** `YYYY-MM-DD` */
    due: string;
    owner: string;
};
