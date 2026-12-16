import './bootstrap';
import Chart from 'chart.js/auto';
import {
    createIcons,
    AlertCircle,
    AlertTriangle,
    ArrowLeft,
    BriefcaseBusiness,
    Building,
    Building2,
    Calendar,
    CheckCircle2,
    ChevronRight,
    Eye,
    EyeOff,
    Filter,
    IdCard,
    Info,
    KeyRound,
    LayoutDashboard,
    Lock,
    LogOut,
    Mail,
    MapPin,
    Menu,
    PanelLeftClose,
    PanelLeftOpen,
    Pencil,
    Phone,
    Plus,
    RotateCcw,
    Save,
    Search,
    ShieldCheck,
    Trash2,
    UserCheck,
    UserCog,
    UserPlus,
    Users,
    UserX,
    X,
} from 'lucide';

window.Chart = Chart;

const appIcons = {
    AlertCircle,
    AlertTriangle,
    ArrowLeft,
    BriefcaseBusiness,
    Building,
    Building2,
    Calendar,
    CheckCircle2,
    ChevronRight,
    Eye,
    EyeOff,
    Filter,
    IdCard,
    Info,
    KeyRound,
    LayoutDashboard,
    Lock,
    LogOut,
    Mail,
    MapPin,
    Menu,
    PanelLeftClose,
    PanelLeftOpen,
    Pencil,
    Phone,
    Plus,
    RotateCcw,
    Save,
    Search,
    ShieldCheck,
    Trash2,
    UserCheck,
    UserCog,
    UserPlus,
    Users,
    UserX,
    X,
};

window.renderLucideIcons = () => {
    createIcons({ icons: appIcons });
};

window.previewPegawaiFoto = (input) => {
    const preview = document.getElementById('foto-preview');
    const placeholder = document.getElementById('foto-placeholder');
    if (!preview || !input.files || !input.files[0]) return;

    const reader = new FileReader();
    reader.onload = (e) => {
        preview.src = e.target?.result || '';
        preview.classList.remove('hidden');
        placeholder?.classList.add('hidden');
        placeholder?.classList.remove('flex');
    };
    reader.readAsDataURL(input.files[0]);
};

document.addEventListener('DOMContentLoaded', () => {
    window.renderLucideIcons();

    // Sidebar desktop collapse/expand
    const collapseBtn = document.getElementById('sidebar-collapse-btn');
    if (collapseBtn) {
        if (localStorage.getItem('hr_sidebar_collapsed') === 'true') {
            document.body.classList.add('sidebar-collapsed');
        }
        collapseBtn.addEventListener('click', () => {
            document.body.classList.toggle('sidebar-collapsed');
            const isCollapsed = document.body.classList.contains('sidebar-collapsed');
            localStorage.setItem('hr_sidebar_collapsed', String(isCollapsed));
        });
    }

    // Sidebar mobile drawer
    const sidebar = document.getElementById('app-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const openBtn = document.getElementById('sidebar-mobile-open');
    const closeBtn = document.getElementById('sidebar-mobile-close');

    const openMobileSidebar = () => {
        if (!sidebar || !backdrop) return;
        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
        document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
    };

    const closeMobileSidebar = () => {
        if (!sidebar || !backdrop) return;
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
        document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
    };

    openBtn?.addEventListener('click', openMobileSidebar);
    closeBtn?.addEventListener('click', closeMobileSidebar);
    backdrop?.addEventListener('click', closeMobileSidebar);

    // Reusable Delete Confirmation Modal
    const deleteModal = document.getElementById('delete-confirm-modal');
    const deleteForm = document.getElementById('delete-confirm-form');
    const deleteTargetName = document.getElementById('delete-target-name');
    const deleteCancelBtns = document.querySelectorAll('[data-close-delete-modal]');

    document.addEventListener('click', (e) => {
        const trigger = e.target.closest('[data-delete-url]');
        if (!trigger || !deleteModal || !deleteForm) return;

        e.preventDefault();
        deleteForm.setAttribute('action', trigger.dataset.deleteUrl || '#');
        if (deleteTargetName) {
            deleteTargetName.textContent = trigger.dataset.deleteName || 'data ini';
        }
        deleteModal.classList.remove('hidden');
        deleteModal.classList.add('flex');
    });

    const closeDeleteModal = () => {
        if (!deleteModal) return;
        deleteModal.classList.add('hidden');
        deleteModal.classList.remove('flex');
    };

    deleteCancelBtns.forEach((btn) => btn.addEventListener('click', closeDeleteModal));
    deleteModal?.addEventListener('click', (e) => {
        if (e.target === deleteModal) closeDeleteModal();
    });

    // Close flash alerts
    document.querySelectorAll('[data-dismiss-alert]').forEach((btn) => {
        btn.addEventListener('click', () => {
            btn.closest('[data-alert-box]')?.remove();
        });
    });
});
