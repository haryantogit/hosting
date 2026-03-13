<script setup>
import { useForm, Link, Head } from '@inertiajs/vue3';
import { onMounted } from 'vue';

const form = useForm({
    email: 'admin@digitalinity.com',
    password: '',
    remember: false,
});

const submit = () => {
    if (typeof route === 'function') {
        form.post(route('member.login'), {
            onFinish: () => form.reset('password'),
        });
    } else {
        form.post('/member/login', {
            onFinish: () => form.reset('password'),
        });
    }
};

onMounted(() => {
    if (window.feather) {
        window.feather.replace();
    }
});
</script>

<template>
    <Head title="Digitalinity || Premium Login" />
    
    <main class="auth-creative-wrapper">
        <div class="creative-card-wrapper">
            <div class="card overflow-hidden shadow-2xl border-0 bg-white/90 backdrop-blur-sm" style="z-index: 1; border-radius: 24px;">
                    <div class="row flex-1 g-0">
                        <div class="col-lg-6 h-100 my-auto order-1 order-lg-0">
                            <!-- Floating Logo for Desktop -->
                            <div class="wd-60 bg-white p-2 rounded-circle shadow-lg position-absolute translate-middle top-50 start-50 d-none d-lg-block border-lime z-index-10">
                                <img src="/assets/img/logo/digitalinity-icon.png" alt="Digitalinity" class="img-fluid rounded-circle">
                            </div>
                            
                            <div class="creative-card-body card-body p-4 p-sm-5 scale-in">
                                <div class="text-center mb-5 d-lg-none">
                                    <img src="/assets/img/logo/digitalinity-icon.png" alt="Digitalinity" class="wd-80 mb-3">
                                </div>
                                <h1 class="fs-28 fw-900 mb-1 color-dark-green tracking-tight">Welcome Back</h1>
                                <p class="fs-14 fw-600 color-lime mb-4 text-uppercase letter-spacing-1">Digital Identity, Infinite Possibilities</p>
                                
                                <form @submit.prevent="submit" class="w-100 mt-4">
                                    <div class="mb-4">
                                        <div class="form-floating custom-form-floating">
                                            <input 
                                                v-model="form.email"
                                                type="email" 
                                                class="form-control" 
                                                id="emailInput"
                                                placeholder="name@example.com"
                                                :class="{ 'is-invalid': form.errors.email }"
                                                required
                                            >
                                            <label for="emailInput" class="fw-600">Email Address</label>
                                            <div v-if="form.errors.email" class="invalid-feedback">
                                                {{ form.errors.email }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-4">
                                        <div class="form-floating custom-form-floating">
                                            <input 
                                                v-model="form.password"
                                                type="password" 
                                                class="form-control" 
                                                id="passwordInput"
                                                placeholder="Password"
                                                :class="{ 'is-invalid': form.errors.password }"
                                                required
                                            >
                                            <label for="passwordInput" class="fw-600">Password</label>
                                            <div v-if="form.errors.password" class="invalid-feedback">
                                                {{ form.errors.password }}
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex align-items-center justify-content-between mt-2">
                                        <div class="form-check custom-check">
                                            <input v-model="form.remember" type="checkbox" class="form-check-input" id="rememberMe">
                                            <label class="form-check-label c-pointer fs-13" for="rememberMe">Stay logged in</label>
                                        </div>
                                        <a href="javascript:void(0);" class="fs-13 fw-bold color-dark-green hover-lime transition">Forgot Password?</a>
                                    </div>
                                    
                                    <div class="mt-5">
                                        <button type="submit" class="btn btn-lg btn-digitalinity-gradient w-100 rounded-pill shadow-lg py-3" :disabled="form.processing">
                                            <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                            {{ form.processing ? 'SIGNING IN...' : 'SIGN IN TO DASHBOARD' }}
                                        </button>
                                    </div>
                                </form>
                                
                                <div class="mt-5 text-center">
                                    <p class="fs-13 text-muted">Technical support ready @ <a href="javascript:void(0);" class="fw-bold color-dark-green underline-hover">Digitalinity Help</a></p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Premium Right Side Panel -->
                        <div class="col-lg-6 order-0 order-lg-1">
                            <div class="h-100 bg-premium-panel position-relative d-flex flex-column align-items-center justify-content-center p-5 text-white overflow-hidden">
                                <div class="glass-overlay"></div>
                                <div class="content-z position-relative text-center">
                                    <img src="/admin-assets/images/auth/auth-user.png" alt="" class="img-fluid mb-4 floating-anim" style="max-height: 320px; filter: drop-shadow(0 20px 30px rgba(0,0,0,0.3));">
                                    <h2 class="text-white fw-900 fs-32 mb-2 tracking-tight">Digital Infrastructure</h2>
                                    <div class="wd-40 h-3 bg-lime mx-auto mb-3 rounded-pill"></div>
                                    <p class="fs-16 opacity-90 mx-auto" style="max-width: 320px;">Manage your premium hosting with the power of infinite possibilities.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </main>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

.auth-creative-wrapper {
    font-family: 'Plus Jakarta Sans', sans-serif;
    min-height: 100vh;
    width: 100%;
    background: linear-gradient(to right, #f1f5f9 50%, #ffffff 50%);
    display: flex;
    align-items: center;
    justify-content: center;
}

.creative-card-wrapper {
    width: 100%;
    max-width: 1040px;
    padding: 24px;
}

.bg-premium-panel {
    background-image: url('/admin-assets/images/auth/digitalinity-auth-bg.png');
    background-size: cover;
    background-position: center;
    min-height: 480px;
}

.glass-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to bottom right, rgba(61, 112, 39, 0.85), rgba(164, 208, 7, 0.6));
    z-index: 1;
}

.content-z { z-index: 2; }
.z-index-10 { z-index: 10; }

.color-lime { color: #A4D007; }
.bg-lime { background-color: #A4D007; }
.color-dark-green { color: #3D7027; }

.border-lime { border: 4px solid #A4D007 !important; }

.btn-digitalinity-gradient {
    background: linear-gradient(90deg, #3D7027 0%, #4a8a2f 100%);
    color: white;
    border: none;
    font-size: 14px;
    font-weight: 800;
    letter-spacing: 0.5px;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.btn-digitalinity-gradient:hover {
    background: linear-gradient(90deg, #A4D007 0%, #8db306 100%);
    color: #1a2e10;
    transform: translateY(-4px) scale(1.02);
    box-shadow: 0 15px 30px rgba(164, 208, 7, 0.3);
}

.form-control:focus {
    border-color: #A4D007;
    box-shadow: 0 0 0 4px rgba(164, 208, 7, 0.15);
}

.custom-form-floating > .form-control {
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    padding: 1.5rem 0.75rem 0.5rem;
    height: 68px;
    font-size: 15px;
    font-weight: 600;
}

.custom-form-floating > label {
    padding: 1.2rem 0.75rem;
    font-weight: 600;
    color: #94a3b8;
    transition: all 0.2s ease;
}

.custom-form-floating > .form-control:focus ~ label,
.custom-form-floating > .form-control:not(:placeholder-shown) ~ label {
    transform: scale(0.85) translateY(-0.75rem) translateX(0.15rem);
    color: #3D7027;
    font-weight: 700;
}

.custom-check .form-check-input:checked {
    background-color: #3D7027;
    border-color: #3D7027;
}

.floating-anim {
    animation: floating 4s ease-in-out infinite;
}

@keyframes floating {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(2deg); }
}

.scale-in {
    animation: scaleIn 0.8s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes scaleIn {
    from { opacity: 0; transform: scale(0.95) translateY(10px); }
    to { opacity: 1; transform: scale(1) translateY(0); }
}

.wd-120 { width: 120px; }
.wd-60 { width: 60px; }
.h-3 { height: 3px; }
.letter-spacing-1 { letter-spacing: 1.5px; }

.hover-lime:hover { color: #A4D007 !important; }
.transition { transition: all 0.3s ease; }
.underline-hover:hover { text-decoration: underline !important; }
</style>
