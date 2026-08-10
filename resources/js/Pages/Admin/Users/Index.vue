<template>
  <HRLayout title="إدارة المستخدمين والصلاحيات">
    <div class="space-y-6">

      <!-- Toast -->
      <SpatialToast ref="toastRef" />

      <!-- Page Header -->
      <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
          <h1 class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white flex items-center gap-2">
            🛡️ إدارة مستخدمي النظام
          </h1>
          <p class="text-[11px] sm:text-xs font-bold text-slate-500 dark:text-white/60 mt-1">
            إنشاء حسابات الموارد البشرية وتحديد صلاحيات الوصول لكل واجهة في النظام
          </p>
        </div>
        <SpatialButton variant="primary" @click="openCreateDrawer">
          <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          <span>إضافة مستخدم جديد</span>
        </SpatialButton>
      </div>

      <!-- Users Table -->
      <SpatialCard padding="p-0" class="overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-right dir-rtl">
            <thead class="bg-slate-50/80 dark:bg-slate-800/50 border-b border-black/5 dark:border-white/5">
              <tr>
                <th class="px-6 py-4 text-xs font-black text-slate-500 dark:text-white/60">المستخدم</th>
                <th class="px-6 py-4 text-xs font-black text-slate-500 dark:text-white/60">الدور</th>
                <th class="px-6 py-4 text-xs font-black text-slate-500 dark:text-white/60">الصلاحيات الممنوحة</th>
                <th class="px-6 py-4 text-xs font-black text-slate-500 dark:text-white/60 text-center">إجراءات</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-black/5 dark:divide-white/5">
              <tr
                v-for="user in users"
                :key="user.id"
                class="hover:bg-slate-50/50 dark:hover:bg-white/5 transition-colors"
              >
                <!-- User Info -->
                <td class="px-6 py-4">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-primary/10 text-primary border border-primary/20 flex items-center justify-center font-black text-sm shrink-0">
                      {{ user.name.charAt(0) }}
                    </div>
                    <div>
                      <div class="font-black text-sm text-slate-900 dark:text-white flex items-center gap-1.5">
                        {{ user.name }}
                        <span v-if="user.is_super_admin" class="text-amber-500" title="مدير رئيسي">👑</span>
                        <span v-if="user.id === $page.props.auth.user.id" class="text-[10px] px-1.5 py-0.5 rounded-md bg-primary/10 text-primary font-black">أنت</span>
                      </div>
                      <div class="text-[11px] font-mono text-slate-500 dark:text-white/60 dir-ltr text-right mt-0.5">
                        @{{ user.username }}
                      </div>
                    </div>
                  </div>
                </td>

                <!-- Role -->
                <td class="px-6 py-4">
                  <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-black border"
                    :class="user.is_super_admin
                      ? 'bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-500/20'
                      : 'bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border-indigo-500/20'"
                  >
                    {{ user.is_super_admin ? '👑 مدير رئيسي' : '🛡️ موارد بشرية' }}
                  </span>
                </td>

                <!-- Permissions -->
                <td class="px-6 py-4">
                  <div v-if="user.is_super_admin" class="text-xs text-amber-600 dark:text-amber-400 font-bold">
                    كل الصلاحيات (مطلقة)
                  </div>
                  <div v-else-if="user.permissions.length > 0" class="flex flex-wrap gap-1 max-w-xs">
                    <span
                      v-for="perm in user.permissions.slice(0, 4)"
                      :key="perm"
                      class="text-[10px] px-2 py-0.5 rounded-md font-bold"
                      :class="permBadgeClass(perm)"
                    >
                      {{ permLabel(perm) }}
                    </span>
                    <span v-if="user.permissions.length > 4" class="text-[10px] px-2 py-0.5 rounded-md bg-slate-100 dark:bg-white/10 text-slate-500 dark:text-white/60 font-bold">
                      +{{ user.permissions.length - 4 }}
                    </span>
                  </div>
                  <div v-else class="text-xs text-slate-400 dark:text-white/40 font-bold italic">
                    لا توجد صلاحيات
                  </div>
                </td>

                <!-- Actions -->
                <td class="px-6 py-4">
                  <div class="flex items-center justify-center gap-2">
                    <button
                      v-if="!user.is_super_admin"
                      @click="openEditDrawer(user)"
                      class="p-2 rounded-xl bg-blue-500/10 hover:bg-blue-500/20 text-blue-600 dark:text-blue-400 transition-colors"
                      title="تعديل الصلاحيات"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </button>
                    <button
                      v-if="!user.is_super_admin && user.id !== $page.props.auth.user.id"
                      @click="confirmDelete(user)"
                      class="p-2 rounded-xl bg-red-500/10 hover:bg-red-500/20 text-red-600 dark:text-red-400 transition-colors"
                      title="حذف المستخدم"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                    <span v-if="user.is_super_admin" class="text-xs text-slate-400 dark:text-white/40 italic">محمي</span>
                  </div>
                </td>
              </tr>

              <tr v-if="users.length === 0">
                <td colspan="4" class="px-6 py-12 text-center text-slate-500 dark:text-white/60 font-bold text-sm">
                  لا يوجد مستخدمين مسجلين بعد.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </SpatialCard>
    </div>

    <!-- ===================== ADD / EDIT DRAWER ===================== -->
    <SpatialDrawer
      :is-open="isDrawerOpen"
      :title="isEditing ? `تعديل بيانات: ${form.name}` : '● إضافة مستخدم HR جديد'"
      width="w-full sm:w-[480px]"
      @close="closeDrawer"
    >
      <form @submit.prevent="submit" class="space-y-5 py-2">

        <!-- Full Name -->
        <SpatialInput
          v-model="form.name"
          label="الاسم الكامل *"
          placeholder="مثال: أحمد محمد"
          :error="formErrors.name"
          required
        />

        <!-- Email -->
        <SpatialInput
          v-model="form.email"
          type="email"
          label="البريد الإلكتروني لحساب المستخدم *"
          placeholder="ahmed.salem@fcpms.ly"
          :error="formErrors.email"
          required
        />

        <!-- Username -->
        <SpatialInput
          v-model="form.username"
          label="اسم المستخدم للدخول (Username)"
          placeholder="admin"
          :error="formErrors.username"
          required
        />

        <!-- Password -->
        <SpatialInput
          v-model="form.password"
          type="password"
          :label="isEditing ? 'كلمة المرور الجديدة' : 'كلمة المرور لتسجيل الدخول'"
          :placeholder="isEditing ? 'اتركه فارغاً لعدم تغيير كلمة المرور' : '••••••••'"
          :error="formErrors.password"
          :required="!isEditing"
        />

        <!-- Divider: Permissions -->
        <div class="pt-2 border-t border-black/10 dark:border-white/10">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-black text-slate-900 dark:text-white">🔐 صلاحيات الوصول</h3>
            <div class="flex gap-2">
              <button type="button" @click="selectAll" class="text-[11px] px-2.5 py-1 rounded-lg bg-primary/10 text-primary font-black hover:bg-primary/20 transition-colors">الكل</button>
              <button type="button" @click="clearAll" class="text-[11px] px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-white/10 text-slate-600 dark:text-white/60 font-black transition-colors">إلغاء</button>
            </div>
          </div>

          <div class="space-y-3">

            <!-- Sites -->
            <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-white/5 border border-black/5 dark:border-white/5 space-y-2">
              <h4 class="text-xs font-black text-indigo-600 dark:text-indigo-400 flex items-center gap-1.5">📍 المواقع الميدانية</h4>
              <div class="flex flex-wrap gap-2">
                <label v-for="p in [['view_sites','عرض فقط'],['manage_sites','إضافة وتعديل'],['delete_sites','حذف']]" :key="p[0]"
                  class="flex items-center gap-1.5 cursor-pointer">
                  <input type="checkbox" :value="p[0]" v-model="form.permissions"
                    class="w-4 h-4 rounded-md accent-primary cursor-pointer" />
                  <span class="text-xs font-bold text-slate-700 dark:text-white/80">{{ p[1] }}</span>
                </label>
              </div>
            </div>

            <!-- Consultants -->
            <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-white/5 border border-black/5 dark:border-white/5 space-y-2">
              <h4 class="text-xs font-black text-emerald-600 dark:text-emerald-400 flex items-center gap-1.5">👨‍💼 الاستشاريين</h4>
              <div class="flex flex-wrap gap-2">
                <label v-for="p in [['view_consultants','عرض فقط'],['manage_consultants','إضافة وتعديل'],['delete_consultants','حذف']]" :key="p[0]"
                  class="flex items-center gap-1.5 cursor-pointer">
                  <input type="checkbox" :value="p[0]" v-model="form.permissions"
                    class="w-4 h-4 rounded-md accent-primary cursor-pointer" />
                  <span class="text-xs font-bold text-slate-700 dark:text-white/80">{{ p[1] }}</span>
                </label>
              </div>
            </div>

            <!-- Schedules -->
            <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-white/5 border border-black/5 dark:border-white/5 space-y-2">
              <h4 class="text-xs font-black text-amber-600 dark:text-amber-400 flex items-center gap-1.5">📅 الجداول والإجازات</h4>
              <div class="flex flex-wrap gap-2">
                <label v-for="p in [['view_schedules','عرض فقط'],['manage_schedules','إدارة الجداول']]" :key="p[0]"
                  class="flex items-center gap-1.5 cursor-pointer">
                  <input type="checkbox" :value="p[0]" v-model="form.permissions"
                    class="w-4 h-4 rounded-md accent-primary cursor-pointer" />
                  <span class="text-xs font-bold text-slate-700 dark:text-white/80">{{ p[1] }}</span>
                </label>
              </div>
            </div>

            <!-- Tasks -->
            <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-white/5 border border-black/5 dark:border-white/5 space-y-2">
              <h4 class="text-xs font-black text-rose-600 dark:text-rose-400 flex items-center gap-1.5">📋 منشئ المهام</h4>
              <div class="flex flex-wrap gap-2">
                <label v-for="p in [['view_tasks','عرض فقط'],['manage_tasks','إدارة المهام']]" :key="p[0]"
                  class="flex items-center gap-1.5 cursor-pointer">
                  <input type="checkbox" :value="p[0]" v-model="form.permissions"
                    class="w-4 h-4 rounded-md accent-primary cursor-pointer" />
                  <span class="text-xs font-bold text-slate-700 dark:text-white/80">{{ p[1] }}</span>
                </label>
              </div>
            </div>

            <!-- Reports & Backups -->
            <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-white/5 border border-black/5 dark:border-white/5 space-y-2">
              <h4 class="text-xs font-black text-blue-600 dark:text-blue-400 flex items-center gap-1.5">📊 التقارير والنسخ</h4>
              <div class="flex flex-wrap gap-2">
                <label v-for="p in [['view_reports','قراءة التقارير'],['manage_backups','النسخ الاحتياطية']]" :key="p[0]"
                  class="flex items-center gap-1.5 cursor-pointer">
                  <input type="checkbox" :value="p[0]" v-model="form.permissions"
                    class="w-4 h-4 rounded-md accent-primary cursor-pointer" />
                  <span class="text-xs font-bold text-slate-700 dark:text-white/80">{{ p[1] }}</span>
                </label>
              </div>
            </div>

          </div>

          <!-- Summary badge -->
          <div class="mt-3 p-3 rounded-xl bg-primary/5 border border-primary/10 flex items-center gap-2">
            <span class="text-primary text-sm">🔐</span>
            <span class="text-xs font-bold text-primary">
              {{ form.permissions.length > 0 ? `تم تحديد ${form.permissions.length} صلاحية` : 'لم يتم تحديد أي صلاحية' }}
            </span>
          </div>
        </div>

        <!-- Actions -->
        <div class="pt-4 flex items-center gap-3">
          <SpatialButton type="submit" variant="primary" class="w-full h-14 font-black" :loading="isSubmitting">
            {{ isEditing ? 'حفظ التغييرات' : 'حفظ المستخدم الجديد' }}
          </SpatialButton>
          <SpatialButton type="button" variant="ghost" class="w-auto h-14 px-6" @click="closeDrawer">
            إلغاء
          </SpatialButton>
        </div>

      </form>
    </SpatialDrawer>

    <!-- Delete Confirmation Modal -->
    <SpatialModal v-model:is-open="isDeleteModalOpen" title="تأكيد الحذف ⚠️" size="md">
      <div class="space-y-5 p-2 text-center">
        <div class="w-16 h-16 rounded-2xl bg-red-500/10 border border-red-500/20 flex items-center justify-center text-3xl mx-auto">🗑️</div>
        <p class="text-sm font-bold text-slate-700 dark:text-white/80 leading-relaxed">
          هل أنت متأكد من حذف المستخدم <span class="text-red-500 font-black">"{{ userToDelete?.name }}"</span>؟<br>
          <span class="text-xs text-slate-500 dark:text-white/50">سيتم حذف حسابه وجميع صلاحياته بشكل نهائي.</span>
        </p>
        <div class="flex justify-center gap-3">
          <SpatialButton variant="ghost" @click="isDeleteModalOpen = false">تراجع</SpatialButton>
          <SpatialButton variant="danger" :disabled="isSubmitting" @click="destroyUser">نعم، احذف</SpatialButton>
        </div>
      </div>
    </SpatialModal>

  </HRLayout>
</template>

<script setup>
import { ref } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import HRLayout from '@/Layouts/HRLayout.vue';
import SpatialCard from '@/Components/Spatial/SpatialCard.vue';
import SpatialButton from '@/Components/Spatial/SpatialButton.vue';
import SpatialInput from '@/Components/Spatial/SpatialInput.vue';
import SpatialDrawer from '@/Components/Spatial/SpatialDrawer.vue';
import SpatialModal from '@/Components/Spatial/SpatialModal.vue';
import SpatialToast from '@/Components/Spatial/SpatialToast.vue';

const props = defineProps({
  users: Array,
  allPermissions: Array,
});

const toastRef         = ref(null);
const isDrawerOpen     = ref(false);
const isEditing        = ref(false);
const isSubmitting     = ref(false);
const isDeleteModalOpen = ref(false);
const userToDelete     = ref(null);
const formErrors       = ref({});

const ALL_PERMS = [
  'view_sites', 'manage_sites', 'delete_sites',
  'view_consultants', 'manage_consultants', 'delete_consultants',
  'view_schedules', 'manage_schedules',
  'view_tasks', 'manage_tasks',
  'view_reports',
  'manage_backups',
];

const form = useForm({
  id: null,
  name: '',
  username: '',
  email: '',
  password: '',
  permissions: [],
});

const resetForm = () => {
  form.reset();
  form.clearErrors();
  formErrors.value = {};
  isEditing.value = false;
};

const openCreateDrawer = () => {
  resetForm();
  isDrawerOpen.value = true;
};

const openEditDrawer = (user) => {
  resetForm();
  isEditing.value    = true;
  form.id            = user.id;
  form.name          = user.name;
  form.username      = user.username;
  form.email         = user.email;
  form.permissions   = [...(user.permissions || [])];
  isDrawerOpen.value = true;
};

const closeDrawer = () => {
  isDrawerOpen.value = false;
};

const selectAll = () => { form.permissions = [...ALL_PERMS]; };
const clearAll  = () => { form.permissions = []; };

const submit = () => {
  isSubmitting.value = true;
  if (isEditing.value) {
    form.put(route('admin.users.update', form.id), {
      preserveScroll: true,
      onSuccess: () => {
        isDrawerOpen.value = false;
        toastRef.value?.addToast('success', 'تم تحديث بيانات المستخدم بنجاح');
      },
      onError: (err) => {
        formErrors.value = err;
        toastRef.value?.addToast('error', Object.values(err)[0] || 'حدث خطأ في البيانات');
      },
      onFinish: () => (isSubmitting.value = false),
    });
  } else {
    form.post(route('admin.users.store'), {
      preserveScroll: true,
      onSuccess: () => {
        isDrawerOpen.value = false;
        toastRef.value?.addToast('success', 'تم إنشاء المستخدم بنجاح');
      },
      onError: (err) => {
        formErrors.value = err;
        toastRef.value?.addToast('error', Object.values(err)[0] || 'حدث خطأ في البيانات');
      },
      onFinish: () => (isSubmitting.value = false),
    });
  }
};

const confirmDelete = (user) => {
  userToDelete.value = user;
  isDeleteModalOpen.value = true;
};

const destroyUser = () => {
  if (!userToDelete.value) return;
  isSubmitting.value = true;
  router.delete(route('admin.users.destroy', userToDelete.value.id), {
    preserveScroll: true,
    onSuccess: () => {
      isDeleteModalOpen.value = false;
      userToDelete.value = null;
      toastRef.value?.addToast('success', 'تم حذف المستخدم بنجاح');
    },
    onError: (err) => {
      toastRef.value?.addToast('error', Object.values(err)[0] || 'حدث خطأ');
    },
    onFinish: () => (isSubmitting.value = false),
  });
};

// Helpers
const PERM_LABELS = {
  'view_sites': 'عرض المواقع',
  'manage_sites': 'إدارة المواقع',
  'delete_sites': 'حذف المواقع',
  'view_consultants': 'عرض الاستشاريين',
  'manage_consultants': 'إدارة الاستشاريين',
  'delete_consultants': 'حذف الاستشاريين',
  'view_schedules': 'عرض الجداول',
  'manage_schedules': 'إدارة الجداول',
  'view_tasks': 'عرض المهام',
  'manage_tasks': 'إدارة المهام',
  'view_reports': 'التقارير',
  'manage_backups': 'النسخ الاحتياطية',
};

const permLabel = (perm) => PERM_LABELS[perm] || perm;

const permBadgeClass = (perm) => {
  if (perm.includes('delete')) return 'bg-red-100 dark:bg-red-500/20 text-red-600 dark:text-red-400';
  if (perm.includes('manage')) return 'bg-amber-100 dark:bg-amber-500/20 text-amber-700 dark:text-amber-400';
  return 'bg-blue-100 dark:bg-blue-500/20 text-blue-700 dark:text-blue-400';
};
</script>
