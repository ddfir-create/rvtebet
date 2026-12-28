export interface VaccineAvailability {
    id: number;
    day: string;
}

export interface Vaccine {
    id: number;
    vaccine_code: string;
    vaccine_name: string;
    description: string;
    stock: 'ada' | 'kosong';
    price: number;
    availabilities: VaccineAvailability[];
}

export interface WorkingTime {
    id: number;
    day: string;
    is_active: boolean;
    open: string;
    closed: string;
    break_start: string | null;
    break_finish: string | null;
}

export interface Holiday {
    id: number;
    holiday: string;
    information: string | null;
}

export interface Biodata {
    id: number;
    user_id: number;
    full_name: string;
    gender: string | null;
    child_order: number | null;
    religion: string | null;
    birth_place: string | null;
    date_of_birth: string;
    whatsapp_number: string;
    nik_number: string | null;
    kk_number: string | null;
    parent_name: string | null;
    parent_nik_number: string | null;
    address: string | null;
    rt: string | null;
    rw: string | null;
    kelurahan: string | null;
    kecamatan: string | null;
    city: string | null;
    province: string | null;
    user?: { id: number; email: string };
}

export interface Registration {
    id: number;
    biodata_id: number;
    registration_code: string;
    day: string;
    arrival_date: string;
    patient_type: 'pasien baru' | 'pasien lama';
    assurance_name: string | null;
    payment_method: 'Asuransi' | 'Non Asuransi' | string;
    notes: string | null;
    status: 'sudah datang' | 'belum datang' | 'tidak datang' | 'dibatalkan';
    estimated_arrival: string;
    queue_number: number;
    biodata?: Biodata;
    vaccines: Vaccine[];
}

export interface User {
    id: number;
    name: string;
    username: string;
    email: string;
    avatar: string | null;
    roles: string[];
    permissions: string[];
    biodata: Biodata | null;
}

export interface SiteProfile {
    id: number;
    logo: string;
    address: string;
    phone_number: string;
    email: string;
}

export interface SiteInfo {
    profile: SiteProfile | null;
    working_times: WorkingTime[];
    holidays: Holiday[];
    service_duration: number;
}
