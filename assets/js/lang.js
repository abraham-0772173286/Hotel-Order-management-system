/* ================================================================
   lang.js  –  Global i18n for Masavu Restaurant
   Include this on every page BEFORE </body>
   Usage: setLang('sw')  or it auto-reads localStorage
   Every element with data-i18n="key" gets its text swapped.
================================================================ */

const TRANSLATIONS = {
  en: {
    /* Sidebar nav */
    rms:'Restaurant Management System', workspace:'WORKSPACE',
    dashboard:'Dashboard', categories:'Categories', products:'Products',
    tables:'Tables', staff:'Staff', waiter:'Waiter', admin:'Admin',
    cashier:'Cashier', chef:'Chef', manager:'Manager', pos:'POS',
    kitchen:'Kitchen', reports:'Reports', settings:'Settings', logout:'Log out',
    ops:'Restaurant operations system',
    /* Topbar */
    selectLang:'Select Language', home:'Home', rights:'All rights reserved.',
    /* Dashboard */
    dashboardSub:'Summary widgets and analytics will appear here.',
    /* Products */
    productsTitle:'Products', addProduct:'Add Product', editProduct:'Edit Product',
    deleteProduct:'Delete Product', productName:'Product Name',
    category:'Category', price:'Price', stock:'Stock', status:'Status',
    image:'Image', save:'Save', cancel:'Cancel', active:'Active', inactive:'Inactive',
    allCategories:'All Categories', drinks:'Drinks', food:'Food', desserts:'Desserts',
    search:'Search', actions:'Actions', noProducts:'No products found.',
    confirmDelete:'Are you sure you want to delete this product?',
    /* POS */
    posTitle:'POS — Waiter Terminal', newOrder:'New', holdOrder:'Hold',
    sendOrder:'Send Order', delivery:'Delivery', dineIn:'Dine In',
    takeAway:'Take Away', currentOrder:'Current Order', subtotal:'Subtotal',
    tax:'Tax (16%)', total:'Total', checkout:'Checkout',
    cartEmpty:'Cart is empty', cartEmptySub:'Tap a menu item to add it',
    allItems:'All Items', categories_label:'CATEGORIES',
    searchPlaceholder:'Search menu items…', noItemsFound:'No items found',
    /* Misc */
    back:'Back',
  },
  sw: {
    rms:'Mfumo wa Usimamizi wa Mgahawa', workspace:'NAFASI YA KAZI',
    dashboard:'Dashibodi', categories:'Kategoria', products:'Bidhaa',
    tables:'Meza', staff:'Wafanyakazi', waiter:'Mhudumu', admin:'Msimamizi',
    cashier:'Mkaguzi', chef:'Mpishi', manager:'Meneja', pos:'POS',
    kitchen:'Jikoni', reports:'Ripoti', settings:'Mipangilio', logout:'Toka',
    ops:'Mfumo wa uendeshaji wa mgahawa',
    selectLang:'Chagua Lugha', home:'Nyumbani', rights:'Haki zote zimehifadhiwa.',
    dashboardSub:'Vipengele vya muhtasari na uchambuzi vitaonekana hapa.',
    productsTitle:'Bidhaa', addProduct:'Ongeza Bidhaa', editProduct:'Hariri Bidhaa',
    deleteProduct:'Futa Bidhaa', productName:'Jina la Bidhaa',
    category:'Kategoria', price:'Bei', stock:'Hisa', status:'Hali',
    image:'Picha', save:'Hifadhi', cancel:'Ghairi', active:'Amilifu', inactive:'Imezimwa',
    allCategories:'Kategoria Zote', drinks:'Vinywaji', food:'Chakula', desserts:'Vitafunio',
    search:'Tafuta', actions:'Vitendo', noProducts:'Hakuna bidhaa zilizopatikana.',
    confirmDelete:'Una uhakika unataka kufuta bidhaa hii?',
    posTitle:'POS — Kituo cha Mhudumu', newOrder:'Mpya', holdOrder:'Simamisha',
    sendOrder:'Tuma Agizo', delivery:'Utoaji', dineIn:'Kula Ndani',
    takeAway:'Chukua Nje', currentOrder:'Agizo la Sasa', subtotal:'Jumla ndogo',
    tax:'Kodi (16%)', total:'Jumla', checkout:'Lipa',
    cartEmpty:'Kikapu kiko wazi', cartEmptySub:'Gusa kipande cha menyu kuongeza',
    allItems:'Vitu Vyote', categories_label:'KATEGORIA',
    searchPlaceholder:'Tafuta vitu vya menyu…', noItemsFound:'Hakuna vitu vilivyopatikana',
    back:'Rudi',
  },
  fr: {
    rms:'Système de Gestion de Restaurant', workspace:'ESPACE DE TRAVAIL',
    dashboard:'Tableau de bord', categories:'Catégories', products:'Produits',
    tables:'Tables', staff:'Personnel', waiter:'Serveur', admin:'Administrateur',
    cashier:'Caissier', chef:'Chef', manager:'Gérant', pos:'POS',
    kitchen:'Cuisine', reports:'Rapports', settings:'Paramètres', logout:'Déconnexion',
    ops:'Système des opérations du restaurant',
    selectLang:'Choisir la langue', home:'Accueil', rights:'Tous droits réservés.',
    dashboardSub:'Les widgets et analyses récapitulatifs apparaîtront ici.',
    productsTitle:'Produits', addProduct:'Ajouter un produit', editProduct:'Modifier le produit',
    deleteProduct:'Supprimer le produit', productName:'Nom du produit',
    category:'Catégorie', price:'Prix', stock:'Stock', status:'Statut',
    image:'Image', save:'Enregistrer', cancel:'Annuler', active:'Actif', inactive:'Inactif',
    allCategories:'Toutes les catégories', drinks:'Boissons', food:'Nourriture', desserts:'Desserts',
    search:'Rechercher', actions:'Actions', noProducts:'Aucun produit trouvé.',
    confirmDelete:'Êtes-vous sûr de vouloir supprimer ce produit ?',
    posTitle:'POS — Terminal Serveur', newOrder:'Nouveau', holdOrder:'Suspendre',
    sendOrder:'Envoyer la commande', delivery:'Livraison', dineIn:'Sur place',
    takeAway:'À emporter', currentOrder:'Commande en cours', subtotal:'Sous-total',
    tax:'Taxe (16%)', total:'Total', checkout:'Paiement',
    cartEmpty:'Panier vide', cartEmptySub:'Appuyez sur un article pour l\'ajouter',
    allItems:'Tous les articles', categories_label:'CATÉGORIES',
    searchPlaceholder:'Rechercher des articles…', noItemsFound:'Aucun article trouvé',
    back:'Retour',
  },
  ar: {
    rms:'نظام إدارة المطعم', workspace:'مساحة العمل',
    dashboard:'لوحة التحكم', categories:'الفئات', products:'المنتجات',
    tables:'الطاولات', staff:'الموظفون', waiter:'نادل', admin:'مشرف',
    cashier:'أمين الصندوق', chef:'طاهٍ', manager:'مدير', pos:'نقطة البيع',
    kitchen:'المطبخ', reports:'التقارير', settings:'الإعدادات', logout:'تسجيل الخروج',
    ops:'نظام عمليات المطعم',
    selectLang:'اختر اللغة', home:'الرئيسية', rights:'جميع الحقوق محفوظة.',
    dashboardSub:'ستظهر هنا ملخصات ولوحات التحليل.',
    productsTitle:'المنتجات', addProduct:'إضافة منتج', editProduct:'تعديل المنتج',
    deleteProduct:'حذف المنتج', productName:'اسم المنتج',
    category:'الفئة', price:'السعر', stock:'المخزون', status:'الحالة',
    image:'الصورة', save:'حفظ', cancel:'إلغاء', active:'نشط', inactive:'غير نشط',
    allCategories:'جميع الفئات', drinks:'مشروبات', food:'طعام', desserts:'حلويات',
    search:'بحث', actions:'إجراءات', noProducts:'لا توجد منتجات.',
    confirmDelete:'هل أنت متأكد أنك تريد حذف هذا المنتج؟',
    posTitle:'نقطة البيع — محطة النادل', newOrder:'جديد', holdOrder:'تعليق',
    sendOrder:'إرسال الطلب', delivery:'توصيل', dineIn:'الأكل في المطعم',
    takeAway:'طلب خارجي', currentOrder:'الطلب الحالي', subtotal:'المجموع الفرعي',
    tax:'الضريبة (16%)', total:'الإجمالي', checkout:'الدفع',
    cartEmpty:'السلة فارغة', cartEmptySub:'اضغط على عنصر لإضافته',
    allItems:'جميع العناصر', categories_label:'الفئات',
    searchPlaceholder:'ابحث عن عناصر القائمة…', noItemsFound:'لم يتم العثور على عناصر',
    back:'رجوع',
  }
};

const LANG_LABELS = { en:'EN', sw:'SW', fr:'FR', ar:'AR' };

function setLang(code) {
  const t = TRANSLATIONS[code] || TRANSLATIONS['en'];
  // Update all data-i18n elements
  document.querySelectorAll('[data-i18n]').forEach(el => {
    const key = el.getAttribute('data-i18n');
    if (t[key] !== undefined) el.textContent = t[key];
  });
  // Update placeholder attributes
  document.querySelectorAll('[data-i18n-placeholder]').forEach(el => {
    const key = el.getAttribute('data-i18n-placeholder');
    if (t[key] !== undefined) el.placeholder = t[key];
  });
  // Update lang label in topbar if present
  const lbl = document.getElementById('currentLangLabel');
  if (lbl) lbl.textContent = LANG_LABELS[code] || code.toUpperCase();
  // RTL for Arabic
  const root = document.getElementById('htmlRoot') || document.documentElement;
  root.setAttribute('dir', code === 'ar' ? 'rtl' : 'ltr');
  root.setAttribute('lang', code);
  // Persist
  localStorage.setItem('lang', code);
  // Allow pages to hook in for dynamic re-renders
  if (typeof onLangChange === 'function') onLangChange(code, t);
}

function initLang() {
  setLang(localStorage.getItem('lang') || 'en');
}
