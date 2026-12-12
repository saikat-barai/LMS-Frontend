/**
 * Z Academy Backend Admin Panel Scripts
 * Handles: Lucide icons, mobile sidebar drawer, profile dropdown, password visibility toggle, and reusable global Toaster.
 */

// Global Reusable Toaster Function — Call window.showToast(message, type, title) from anywhere
window.showToast = function (message, type = 'success', title = null) {
    let container = document.getElementById('global-toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'global-toast-container';
        container.className = 'pointer-events-none fixed right-4 top-4 z-[9999] flex w-full max-w-sm flex-col gap-2.5 sm:right-6 sm:top-5';
        document.body.appendChild(container);
    }

    const styles = {
        success: {
            defaultTitle: 'Success',
            iconBg: 'bg-emerald-50 text-emerald-600 ring-1 ring-emerald-200',
            barColor: 'bg-emerald-500',
            svg: '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>',
        },
        error: {
            defaultTitle: 'Error',
            iconBg: 'bg-rose-50 text-rose-600 ring-1 ring-rose-200',
            barColor: 'bg-rose-500',
            svg: '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>',
        },
        warning: {
            defaultTitle: 'Warning',
            iconBg: 'bg-amber-50 text-amber-600 ring-1 ring-amber-200',
            barColor: 'bg-amber-500',
            svg: '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>',
        },
        info: {
            defaultTitle: 'Notice',
            iconBg: 'bg-[#f4f0ff] text-[#3b2670] ring-1 ring-[#3b2670]/20',
            barColor: 'bg-[#6d28d9]',
            svg: '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>',
        },
    };

    const config = styles[type] || styles.success;
    const toastTitle = title || config.defaultTitle;

    const toastEl = document.createElement('div');
    toastEl.className = 'lms-toast-item p-4';
    toastEl.innerHTML = `
        <div class="flex items-start gap-3">
            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg ${config.iconBg}">
                ${config.svg}
            </span>
            <div class="min-w-0 flex-1 pt-0.5">
                <div class="font-display text-xs font-bold text-slate-900 sm:text-sm">${toastTitle}</div>
                <p class="mt-0.5 text-xs leading-relaxed text-slate-600">${message}</p>
            </div>
            <button type="button" aria-label="Close notification" class="toast-close-btn grid h-7 w-7 shrink-0 place-items-center rounded-md text-slate-400 transition-colors hover:bg-slate-100 hover:text-slate-700">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        <div class="lms-toast-progress ${config.barColor}"></div>
    `;

    const dismissToast = () => {
        if (toastEl.classList.contains('is-leaving')) return;
        toastEl.classList.add('is-leaving');
        setTimeout(() => {
            toastEl.remove();
        }, 180);
    };

    const closeBtn = toastEl.querySelector('.toast-close-btn');
    if (closeBtn) {
        closeBtn.addEventListener('click', dismissToast);
    }

    container.appendChild(toastEl);
    setTimeout(dismissToast, 4000);
};

document.addEventListener('DOMContentLoaded', () => {
    // 1. Initialize Lucide Icons
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    // 2. Render Any Initial Session Flash Toasts
    const toastContainer = document.getElementById('global-toast-container');
    if (toastContainer) {
        try {
            const initialToasts = JSON.parse(toastContainer.getAttribute('data-initial-toasts') || '[]');
            initialToasts.forEach((t) => {
                window.showToast(t.message, t.type || 'success', t.title || null);
            });
        } catch (e) {
            // Ignore malformed JSON
        }
    }

    // 3. Mobile Sidebar Drawer Toggle
    const sidebar = document.getElementById('admin-sidebar');
    const backdrop = document.getElementById('admin-sidebar-backdrop');
    const openBtn = document.getElementById('admin-sidebar-open');
    const closeBtn = document.getElementById('admin-sidebar-close');

    const openSidebar = () => {
        if (!sidebar || !backdrop) return;
        sidebar.classList.add('is-open');
        backdrop.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    };

    const closeSidebar = () => {
        if (!sidebar || !backdrop) return;
        sidebar.classList.remove('is-open');
        backdrop.classList.add('hidden');
        document.body.style.overflow = '';
    };

    if (openBtn) {
        openBtn.addEventListener('click', openSidebar);
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', closeSidebar);
    }

    if (backdrop) {
        backdrop.addEventListener('click', closeSidebar);
    }

    // 4. Header Profile Dropdown Toggle
    const profileBtn = document.getElementById('admin-profile-btn');
    const profileMenu = document.getElementById('admin-profile-menu');

    if (profileBtn && profileMenu) {
        profileBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            profileMenu.classList.toggle('hidden');
        });

        document.addEventListener('click', (e) => {
            if (!profileMenu.contains(e.target) && !profileBtn.contains(e.target)) {
                profileMenu.classList.add('hidden');
            }
        });
    }

    // 5. Password Visibility Toggle (Eye / Eye-Off Icon)
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const inputId = btn.getAttribute('data-toggle-password');
            const input = document.getElementById(inputId);
            if (!input) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';

            const eyeOpen = btn.querySelector('.eye-open');
            const eyeClosed = btn.querySelector('.eye-closed');
            if (eyeOpen && eyeClosed) {
                eyeOpen.classList.toggle('hidden', isPassword);
                eyeClosed.classList.toggle('hidden', !isPassword);
            }
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeSidebar();
            if (profileMenu) {
                profileMenu.classList.add('hidden');
            }
        }
    });

    // 6. Classes & Subjects Module: Live Image Preview & Dynamic Add/Edit Form Mode
    const classFormCard = document.getElementById('class-form-card');
    const classForm = document.getElementById('class-Quick-form');
    const classFormMethod = document.getElementById('class-form-method');
    const classFormTitle = document.getElementById('class-form-title');
    const classFormSubtitle = document.getElementById('class-form-subtitle');
    const classFormSubmitText = document.getElementById('class-form-submit-text');
    const classFormCancel = document.getElementById('class-form-cancel');
    const classNameInput = document.getElementById('class_name');
    const classSortOrderInput = document.getElementById('class_sort_order');
    const classStatusInput = document.getElementById('class_status');
    const classImageInput = document.getElementById('class_image');
    const classImagePreview = document.getElementById('class-image-preview');
    const classImagePlaceholder = document.getElementById('class-image-placeholder');
    const classImageLabel = document.getElementById('class-image-label');
    const entityLabel = (classForm && classForm.getAttribute('data-entity-label')) || 'Class';

    const resetClassForm = () => {
        if (!classForm) return;
        classForm.reset();
        const storeUrl = classForm.getAttribute('data-store-url');
        if (storeUrl) {
            classForm.setAttribute('action', storeUrl);
        }
        if (classFormMethod) {
            classFormMethod.value = 'POST';
        }
        if (classFormTitle) classFormTitle.textContent = `Add New ${entityLabel}`;
        if (classFormSubtitle) classFormSubtitle.textContent = `Create a new academic ${entityLabel.toLowerCase()}`;
        if (classFormSubmitText) classFormSubmitText.textContent = `Save ${entityLabel}`;
        if (classFormCancel) classFormCancel.classList.add('hidden');
        if (classSortOrderInput) classSortOrderInput.value = '0';
        if (classImagePreview) {
            classImagePreview.src = '';
            classImagePreview.classList.add('hidden');
        }
        if (classImagePlaceholder) {
            classImagePlaceholder.classList.remove('hidden');
        }
        if (classImageLabel) {
            classImageLabel.textContent = 'Click to upload image';
        }
    };

    if (classFormCancel) {
        classFormCancel.addEventListener('click', resetClassForm);
    }

    if (classImageInput) {
        classImageInput.addEventListener('change', (e) => {
            const file = e.target.files && e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (ev) => {
                if (classImagePreview && ev.target?.result) {
                    classImagePreview.src = ev.target.result;
                    classImagePreview.classList.remove('hidden');
                }
                if (classImagePlaceholder) {
                    classImagePlaceholder.classList.add('hidden');
                }
                if (classImageLabel) {
                    classImageLabel.textContent = file.name;
                }
            };
            reader.readAsDataURL(file);
        });
    }

    document.querySelectorAll('[data-edit-class]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const itemLabel = btn.getAttribute('data-entity-label') || entityLabel;
            const updateUrl = btn.getAttribute('data-update-url') || '';
            const name = btn.getAttribute('data-class-name') || '';
            const sortOrder = btn.getAttribute('data-class-sort-order') || '0';
            const status = btn.getAttribute('data-class-status') || 'active';
            const image = btn.getAttribute('data-class-image') || '';

            if (classForm && updateUrl) {
                classForm.setAttribute('action', updateUrl);
            }
            if (classFormMethod) {
                classFormMethod.value = 'PUT';
            }
            if (classNameInput) classNameInput.value = name;
            if (classSortOrderInput) classSortOrderInput.value = sortOrder;
            if (classStatusInput) classStatusInput.value = status;
            if (classFormTitle) classFormTitle.textContent = `Edit ${itemLabel}`;
            if (classFormSubtitle) classFormSubtitle.textContent = `Update selected ${itemLabel.toLowerCase()} details`;
            if (classFormSubmitText) classFormSubmitText.textContent = `Update ${itemLabel}`;
            if (classFormCancel) classFormCancel.classList.remove('hidden');

            if (image && classImagePreview) {
                classImagePreview.src = image;
                classImagePreview.classList.remove('hidden');
                if (classImagePlaceholder) classImagePlaceholder.classList.add('hidden');
                if (classImageLabel) classImageLabel.textContent = 'Change current image';
            } else if (classImagePreview) {
                classImagePreview.src = '';
                classImagePreview.classList.add('hidden');
                if (classImagePlaceholder) classImagePlaceholder.classList.remove('hidden');
                if (classImageLabel) classImageLabel.textContent = 'Click to upload image';
            }

            if (classFormCard && classNameInput) {
                classFormCard.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                setTimeout(() => classNameInput.focus(), 150);
            }
        });
    });

    // 7. Instructor Module: Dynamic Repeatable Social Media Rows
    const socialContainer = document.getElementById('social-links-container');
    const addSocialBtn = document.getElementById('add-social-row-btn');

    if (socialContainer && addSocialBtn) {
        let iconOptions = [];
        try {
            iconOptions = JSON.parse(socialContainer.getAttribute('data-icon-options') || '[]');
        } catch (e) {
            iconOptions = [{ icon: 'facebook', title: 'Facebook', label: 'Facebook (facebook)' }];
        }

        const bindSocialRowEvents = (row) => {
            const selectEl = row.querySelector('[data-social-icon-select]');
            const titleInput = row.querySelector('[data-social-title-input]');
            const removeBtn = row.querySelector('[data-remove-social-row]');

            if (selectEl && titleInput) {
                selectEl.addEventListener('change', () => {
                    const selectedOption = selectEl.options[selectEl.selectedIndex];
                    const defaultTitle = selectedOption ? selectedOption.getAttribute('data-default-title') : '';
                    if (defaultTitle) {
                        titleInput.value = defaultTitle;
                    }
                });
            }

            if (removeBtn) {
                removeBtn.addEventListener('click', () => {
                    const allRows = socialContainer.querySelectorAll('[data-social-row]');
                    if (allRows.length > 1) {
                        row.remove();
                    } else {
                        const urlInput = row.querySelector('input[name$="[url]"]');
                        if (urlInput) urlInput.value = '';
                    }
                });
            }
        };

        socialContainer.querySelectorAll('[data-social-row]').forEach(bindSocialRowEvents);

        addSocialBtn.addEventListener('click', () => {
            const nextIndex = Date.now();
            const defaultOpt = iconOptions[0] || { icon: 'facebook', title: 'Facebook', label: 'Facebook (facebook)' };
            const optionsHtml = iconOptions
                .map(
                    (opt) =>
                        `<option value="${opt.icon}" data-default-title="${opt.title}">${opt.label}</option>`
                )
                .join('');

            const row = document.createElement('div');
            row.setAttribute('data-social-row', '');
            row.className =
                'grid grid-cols-1 gap-3 rounded-xl border border-slate-200/80 bg-slate-50/50 p-3.5 sm:grid-cols-12 sm:items-end';
            row.innerHTML = `
                <div class="sm:col-span-4">
                    <label class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        Icon Class
                    </label>
                    <select
                        name="social_links[${nextIndex}][icon]"
                        data-social-icon-select
                        class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-white px-3 text-xs font-medium text-slate-800 sm:text-sm"
                    >
                        ${optionsHtml}
                    </select>
                </div>
                <div class="sm:col-span-3">
                    <label class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        Title
                    </label>
                    <input
                        type="text"
                        name="social_links[${nextIndex}][title]"
                        data-social-title-input
                        value="${defaultOpt.title}"
                        placeholder="e.g., Facebook"
                        class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-white px-3 text-xs text-slate-900 sm:text-sm"
                    >
                </div>
                <div class="sm:col-span-4">
                    <label class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        Profile Link / URL
                    </label>
                    <input
                        type="text"
                        name="social_links[${nextIndex}][url]"
                        value=""
                        placeholder="https://facebook.com/..."
                        class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-white px-3 text-xs text-slate-900 sm:text-sm"
                    >
                </div>
                <div class="flex justify-end sm:col-span-1">
                    <button
                        type="button"
                        data-remove-social-row
                        title="Remove Link"
                        class="grid h-10 w-10 place-items-center rounded-xl border border-slate-200 bg-white text-slate-400 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600"
                    >
                        <i data-lucide="trash-2" class="h-4 w-4"></i>
                    </button>
                </div>
            `;

            socialContainer.appendChild(row);
            bindSocialRowEvents(row);
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    }

    // 8. Real-Time Search for Instructors Table (Instant Filter + Debounced Live Fetch)
    const instructorSearchInput = document.getElementById('instructor-realtime-search');
    const instructorTableWrapper = document.getElementById('instructor-table-wrapper');
    const instructorCountBadge = document.getElementById('instructor-count-badge');
    const instructorSearchSpinner = document.getElementById('instructor-search-spinner');

    if (instructorSearchInput && instructorTableWrapper) {
        let searchTimeout = null;
        let activeController = null;

        instructorSearchInput.addEventListener('input', () => {
            const query = instructorSearchInput.value.trim();
            const lowerQuery = query.toLowerCase();

            // Immediate zero-latency client-side row filter on current page
            const currentRows = instructorTableWrapper.querySelectorAll('[data-instructor-row]');
            if (currentRows.length > 0) {
                currentRows.forEach((row) => {
                    const text = row.getAttribute('data-search-text') || '';
                    row.classList.toggle('hidden', lowerQuery !== '' && !text.includes(lowerQuery));
                });
            }

            if (searchTimeout) {
                clearTimeout(searchTimeout);
            }

            searchTimeout = setTimeout(async () => {
                const baseUrl = instructorSearchInput.getAttribute('data-search-url') || window.location.pathname;
                const url = new URL(baseUrl, window.location.origin);
                if (query !== '') {
                    url.searchParams.set('search', query);
                }

                if (activeController) {
                    activeController.abort();
                }
                activeController = new AbortController();

                if (instructorSearchSpinner) {
                    instructorSearchSpinner.classList.remove('hidden');
                    instructorSearchSpinner.classList.add('flex');
                }

                try {
                    const response = await fetch(url.toString(), {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        signal: activeController.signal,
                    });

                    if (!response.ok) return;

                    const html = await response.text();
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');

                    const newWrapper = doc.getElementById('instructor-table-wrapper');
                    const newBadge = doc.getElementById('instructor-count-badge');

                    if (newWrapper) {
                        instructorTableWrapper.innerHTML = newWrapper.innerHTML;
                    }
                    if (newBadge && instructorCountBadge) {
                        instructorCountBadge.textContent = newBadge.textContent;
                    }

                    window.history.replaceState({}, '', url.toString());

                    if (typeof lucide !== 'undefined') {
                        lucide.createIcons();
                    }
                } catch (err) {
                    // Ignore abort errors
                } finally {
                    if (instructorSearchSpinner) {
                        instructorSearchSpinner.classList.add('hidden');
                        instructorSearchSpinner.classList.remove('flex');
                    }
                }
            }, 220);
        });
    }

    // 9. Batches Module: Custom Class Dropdown & Dynamic Add/Edit Form Mode
    const batchFormCard = document.getElementById('batch-form-card');
    const batchForm = document.getElementById('batch-quick-form');
    const batchFormMethod = document.getElementById('batch-form-method');
    const batchFormTitle = document.getElementById('batch-form-title');
    const batchFormSubtitle = document.getElementById('batch-form-subtitle');
    const batchFormSubmitText = document.getElementById('batch-form-submit-text');
    const batchFormCancel = document.getElementById('batch-form-cancel');
    const batchNameInput = document.getElementById('batch_name');
    const batchClassIdInput = document.getElementById('batch_class_id');
    const batchFeaturedInput = document.getElementById('batch_is_featured');
    const batchSortOrderInput = document.getElementById('batch_sort_order');
    const batchStatusInput = document.getElementById('batch_status');
    const batchImageInput = document.getElementById('batch_image');
    const batchImagePreview = document.getElementById('batch-image-preview');
    const batchImagePlaceholder = document.getElementById('batch-image-placeholder');
    const batchImageLabel = document.getElementById('batch-image-label');

    // Custom Class Dropdown Elements
    const customClassDropdown = document.getElementById('custom-class-dropdown');
    const classDropdownTrigger = document.getElementById('class-dropdown-trigger');
    const classDropdownMenu = document.getElementById('class-dropdown-menu');
    const classDropdownChevron = document.getElementById('class-dropdown-chevron');
    const classDropdownLabel = document.getElementById('class-dropdown-selected-label');
    const classOptions = document.querySelectorAll('[data-class-option]');

    const toggleClassDropdown = (open = null) => {
        if (!classDropdownMenu) return;
        const shouldOpen = open !== null ? open : classDropdownMenu.classList.contains('hidden');
        classDropdownMenu.classList.toggle('hidden', !shouldOpen);
        if (classDropdownTrigger) {
            classDropdownTrigger.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
        }
        if (classDropdownChevron) {
            classDropdownChevron.style.transform = shouldOpen ? 'rotate(180deg)' : '';
        }
    };

    if (classDropdownTrigger) {
        classDropdownTrigger.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            toggleClassDropdown();
        });

        document.addEventListener('click', (e) => {
            if (customClassDropdown && !customClassDropdown.contains(e.target)) {
                toggleClassDropdown(false);
            }
        });
    }

    const selectClassOption = (id, name) => {
        if (batchClassIdInput) {
            batchClassIdInput.value = id || '';
        }
        if (classDropdownLabel) {
            classDropdownLabel.textContent = name || 'Choose an Academic Class...';
            classDropdownLabel.className = id ? 'font-semibold text-[#3b2670]' : 'font-medium text-slate-700';
        }
        classOptions.forEach((opt) => {
            const isMatch = opt.getAttribute('data-id') === String(id);
            const check = opt.querySelector('.class-option-check');
            if (check) {
                check.classList.toggle('hidden', !isMatch);
            }
        });
        toggleClassDropdown(false);
    };

    classOptions.forEach((opt) => {
        opt.addEventListener('click', () => {
            const id = opt.getAttribute('data-id') || '';
            const name = opt.getAttribute('data-name') || '';
            selectClassOption(id, name);
        });
    });

    const resetBatchForm = () => {
        if (!batchForm) return;
        batchForm.reset();
        const storeUrl = batchForm.getAttribute('data-store-url');
        if (storeUrl) {
            batchForm.setAttribute('action', storeUrl);
        }
        if (batchFormMethod) {
            batchFormMethod.value = 'POST';
        }
        if (batchFormTitle) batchFormTitle.textContent = 'Add New Batch';
        if (batchFormSubtitle) batchFormSubtitle.textContent = 'Create a new batch under a class';
        if (batchFormSubmitText) batchFormSubmitText.textContent = 'Save Batch';
        if (batchFormCancel) batchFormCancel.classList.add('hidden');
        if (batchFeaturedInput) batchFeaturedInput.checked = false;
        if (batchSortOrderInput) batchSortOrderInput.value = '0';

        selectClassOption('', '');

        if (batchImagePreview) {
            batchImagePreview.src = '';
            batchImagePreview.classList.add('hidden');
        }
        if (batchImagePlaceholder) {
            batchImagePlaceholder.classList.remove('hidden');
        }
        if (batchImageLabel) {
            batchImageLabel.textContent = 'Click to upload image';
        }
    };

    if (batchFormCancel) {
        batchFormCancel.addEventListener('click', resetBatchForm);
    }

    if (batchImageInput) {
        batchImageInput.addEventListener('change', (e) => {
            const file = e.target.files && e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (ev) => {
                if (batchImagePreview && ev.target?.result) {
                    batchImagePreview.src = ev.target.result;
                    batchImagePreview.classList.remove('hidden');
                }
                if (batchImagePlaceholder) {
                    batchImagePlaceholder.classList.add('hidden');
                }
                if (batchImageLabel) {
                    batchImageLabel.textContent = file.name;
                }
            };
            reader.readAsDataURL(file);
        });
    }

    document.querySelectorAll('[data-edit-batch]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const updateUrl = btn.getAttribute('data-update-url') || '';
            const name = btn.getAttribute('data-batch-name') || '';
            const classId = btn.getAttribute('data-batch-class-id') || '';
            const className = btn.getAttribute('data-batch-class-name') || '';
            const isFeatured = btn.getAttribute('data-batch-featured') === '1';
            const sortOrder = btn.getAttribute('data-batch-sort-order') || '0';
            const status = btn.getAttribute('data-batch-status') || 'active';
            const image = btn.getAttribute('data-batch-image') || '';

            if (batchForm && updateUrl) {
                batchForm.setAttribute('action', updateUrl);
            }
            if (batchFormMethod) {
                batchFormMethod.value = 'PUT';
            }
            if (batchNameInput) batchNameInput.value = name;
            if (batchStatusInput) batchStatusInput.value = status;
            if (batchFeaturedInput) batchFeaturedInput.checked = isFeatured;
            if (batchSortOrderInput) batchSortOrderInput.value = sortOrder;

            selectClassOption(classId, className);

            if (batchFormTitle) batchFormTitle.textContent = 'Edit Batch';
            if (batchFormSubtitle) batchFormSubtitle.textContent = 'Update selected batch details';
            if (batchFormSubmitText) batchFormSubmitText.textContent = 'Update Batch';
            if (batchFormCancel) batchFormCancel.classList.remove('hidden');

            if (image && batchImagePreview) {
                batchImagePreview.src = image;
                batchImagePreview.classList.remove('hidden');
                if (batchImagePlaceholder) batchImagePlaceholder.classList.add('hidden');
                if (batchImageLabel) batchImageLabel.textContent = 'Change current image';
            } else if (batchImagePreview) {
                batchImagePreview.src = '';
                batchImagePreview.classList.add('hidden');
                if (batchImagePlaceholder) batchImagePlaceholder.classList.remove('hidden');
                if (batchImageLabel) batchImageLabel.textContent = 'Click to upload image';
            }

            if (batchFormCard && batchNameInput) {
                batchFormCard.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                setTimeout(() => batchNameInput.focus(), 150);
            }
        });
    });

    // 10. Courses & Combos Real-Time Search, Type Filter & Quick Preview Modal
    const courseSearchInput = document.getElementById('course-realtime-search');
    const courseTableWrapper = document.getElementById('course-table-wrapper');
    const courseTypeTabs = document.querySelectorAll('[data-course-type-filter]');
    const courseCountBadge = document.getElementById('course-count-badge');
    const courseSearchSpinner = document.getElementById('course-search-spinner');

    const previewModal = document.getElementById('course-preview-modal');
    const previewBody = document.getElementById('course-preview-body');
    const previewClose = document.getElementById('course-preview-close');

    const closeCoursePreview = () => {
        if (!previewModal) return;
        previewModal.classList.add('hidden');
        previewModal.classList.remove('flex');
    };

    previewClose?.addEventListener('click', closeCoursePreview);
    previewModal?.addEventListener('click', (e) => {
        if (e.target === previewModal) closeCoursePreview();
    });

    const bindCoursePreviewButtons = () => {
        document.querySelectorAll('[data-preview-course]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (!previewModal || !previewBody) return;

                try {
                    const item = JSON.parse(btn.getAttribute('data-preview-course') || '{}');
                    const regular = Number(item.regular_price || 0);
                    const sale = item.sale_price !== null && item.sale_price !== undefined ? Number(item.sale_price) : regular;
                    const savings = Math.max(0, regular - sale);

                    const comboItemsHtml = item.type === 'combo' && (item.combo_items || []).length > 0
                        ? `
                            <div class="rounded-xl border border-[#3b2670]/15 bg-[#f9f7ff] p-3.5">
                                <div class="text-xs font-bold text-[#3b2670]">Included Courses (${item.combo_items.length})</div>
                                <div class="mt-2 space-y-1.5">
                                    ${item.combo_items.map((title, idx) => `
                                        <div class="flex items-center gap-2 rounded-lg border border-slate-200/80 bg-white px-3 py-2 text-xs font-medium text-[#3b2670]">
                                            <span class="font-mono text-[11px] font-bold text-slate-400">#${idx + 1}</span>
                                            <span>${title}</span>
                                        </div>
                                    `).join('')}
                                </div>
                            </div>
                        `
                        : '';

                    const subjectsHtml = item.type !== 'combo' && (item.subject_names || []).length > 0
                        ? `
                            <div class="flex flex-wrap gap-1.5">
                                ${item.subject_names.map((s) => `<span class="rounded-lg bg-[#f4f0ff] px-2.5 py-1 text-xs font-semibold text-[#3b2670]">${s}</span>`).join('')}
                            </div>
                        `
                        : '';

                    const fullDescHtml = item.description
                        ? `<div class="rounded-xl border border-slate-200/80 bg-slate-50/50 p-3.5 text-xs leading-relaxed text-slate-700 [&_ol]:list-decimal [&_ol]:pl-5 [&_p]:mb-1.5 [&_ul]:list-disc [&_ul]:pl-5">${item.description}</div>`
                        : '';

                    previewBody.innerHTML = `
                        <div class="space-y-4">
                            <div class="relative aspect-video w-full overflow-hidden rounded-xl border border-slate-200 bg-slate-100">
                                <img src="${item.thumbnail || ''}" alt="${item.title || ''}" class="h-full w-full object-cover">
                                <span class="absolute left-3 top-3 rounded-full bg-[#3b2670] px-3 py-1 text-xs font-bold uppercase text-white">
                                    ${item.type === 'combo' ? 'Combo' : 'Course'}
                                </span>
                                <span class="absolute right-3 top-3 rounded-full bg-white/95 px-3 py-1 text-xs font-bold uppercase text-[#3b2670] shadow-xs">
                                    ${item.delivery_mode === 'offline' ? 'Offline' : 'Online'}
                                </span>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-lg bg-[#f4f0ff] px-2.5 py-1 text-xs font-bold text-[#3b2670]">${item.class_name || ''}</span>
                                <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">${item.batch_name || ''}</span>
                            </div>

                            <div>
                                <h4 class="font-display text-lg font-bold text-slate-900">${item.title || ''}</h4>
                                ${item.short_description ? `<p class="mt-1 text-xs leading-relaxed text-slate-600 sm:text-sm">${item.short_description}</p>` : ''}
                            </div>

                            ${subjectsHtml}
                            ${comboItemsHtml}
                            ${fullDescHtml}

                            <div class="flex items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50/70 px-4 py-3">
                                <div class="flex items-baseline gap-2">
                                    <span class="font-display text-xl font-bold text-[#3b2670]">৳${sale.toLocaleString()}</span>
                                    ${savings > 0 ? `<span class="text-xs text-slate-400 line-through">৳${regular.toLocaleString()}</span>` : ''}
                                </div>
                                ${savings > 0 ? `<span class="rounded-lg bg-emerald-600 px-3 py-1 text-xs font-bold text-white">Save ৳${savings.toLocaleString()}</span>` : ''}
                            </div>
                        </div>
                    `;

                    previewModal.classList.remove('hidden');
                    previewModal.classList.add('flex');
                } catch (err) {
                    window.showToast?.('Could not open preview modal.', 'error');
                }
            });
        });
    };

    bindCoursePreviewButtons();

    if (courseSearchInput && courseTableWrapper) {
        let activeCourseType = new URLSearchParams(window.location.search).get('type') || 'all';
        let courseSearchTimeout = null;
        let courseFetchController = null;

        const fetchCoursesTable = () => {
            const query = courseSearchInput.value.trim();
            const baseUrl = courseSearchInput.getAttribute('data-search-url') || window.location.pathname;
            const url = new URL(baseUrl, window.location.origin);

            if (query !== '') {
                url.searchParams.set('search', query);
            }
            if (activeCourseType !== 'all') {
                url.searchParams.set('type', activeCourseType);
            }

            if (courseFetchController) {
                courseFetchController.abort();
            }
            courseFetchController = new AbortController();

            if (courseSearchSpinner) {
                courseSearchSpinner.classList.remove('hidden');
                courseSearchSpinner.classList.add('flex');
            }

            fetch(url.toString(), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: courseFetchController.signal,
            })
                .then((res) => (res.ok ? res.text() : null))
                .then((html) => {
                    if (!html) return;
                    const doc = new DOMParser().parseFromString(html, 'text/html');
                    const newWrapper = doc.getElementById('course-table-wrapper');
                    const newBadge = doc.getElementById('course-count-badge');

                    if (newWrapper) {
                        courseTableWrapper.innerHTML = newWrapper.innerHTML;
                    }
                    if (newBadge && courseCountBadge) {
                        courseCountBadge.textContent = newBadge.textContent;
                    }

                    window.history.replaceState({}, '', url.toString());
                    bindCoursePreviewButtons();

                    if (typeof lucide !== 'undefined') {
                        lucide.createIcons();
                    }
                })
                .catch(() => {
                    // Ignore abort errors
                })
                .finally(() => {
                    if (courseSearchSpinner) {
                        courseSearchSpinner.classList.add('hidden');
                        courseSearchSpinner.classList.remove('flex');
                    }
                });
        };

        courseSearchInput.addEventListener('input', () => {
            const lowerQuery = courseSearchInput.value.trim().toLowerCase();
            courseTableWrapper.querySelectorAll('[data-course-row]').forEach((row) => {
                const rowType = row.getAttribute('data-course-type') || '';
                const rowText = row.getAttribute('data-search-text') || '';
                const matchesType = activeCourseType === 'all' || rowType === activeCourseType;
                const matchesSearch = lowerQuery === '' || rowText.includes(lowerQuery);
                row.classList.toggle('hidden', !(matchesType && matchesSearch));
            });

            if (courseSearchTimeout) clearTimeout(courseSearchTimeout);
            courseSearchTimeout = setTimeout(fetchCoursesTable, 220);
        });

        courseTypeTabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                activeCourseType = tab.getAttribute('data-course-type-filter') || 'all';
                courseTypeTabs.forEach((btn) => {
                    const isActive = btn === tab;
                    btn.classList.toggle('bg-[#3b2670]', isActive);
                    btn.classList.toggle('text-white', isActive);
                    btn.classList.toggle('shadow-sm', isActive);
                    btn.classList.toggle('text-slate-600', !isActive);
                });
                fetchCoursesTable();
            });
        });
    }

    // 11. Courses & Combos Create/Edit Builder
    const builderForm = document.getElementById('course-builder-form');
    if (builderForm) {
        const typeInput = document.getElementById('course_type_input');
        const typeOptions = document.querySelectorAll('[data-select-course-type]');
        const comboBuilderCard = document.getElementById('combo-builder-card');
        const liveTypeBadge = document.getElementById('live-preview-type-badge');
        const liveComboBox = document.getElementById('live-preview-combo-box');
        const liveComboList = document.getElementById('live-preview-combo-list');

        const titleInput = document.getElementById('course_title_input');
        const liveTitle = document.getElementById('live-preview-title');
        const modeSelect = document.getElementById('course_delivery_mode');
        const liveModeBadge = document.getElementById('live-preview-mode-badge');

        const regularPriceInput = document.getElementById('course_regular_price');
        const salePriceInput = document.getElementById('course_sale_price');
        const discountPill = document.getElementById('course-discount-pill');
        const liveSalePrice = document.getElementById('live-preview-sale-price');
        const liveRegularPrice = document.getElementById('live-preview-regular-price');
        const liveSaveText = document.getElementById('live-preview-save-text');

        const thumbInput = document.getElementById('course_thumbnail_input');
        const thumbFilename = document.getElementById('course-thumb-filename');
        const liveThumb = document.getElementById('live-preview-thumb');
        const liveThumbPlaceholder = document.getElementById('live-preview-thumb-placeholder');

        // Type Switcher (Single vs Combo)
        typeOptions.forEach((btn) => {
            btn.addEventListener('click', () => {
                const chosen = btn.getAttribute('data-select-course-type') || 'single';
                if (typeInput) typeInput.value = chosen;

                typeOptions.forEach((opt) => {
                    const active = opt.getAttribute('data-select-course-type') === chosen;
                    opt.classList.toggle('border-[#3b2670]', active);
                    opt.classList.toggle('bg-[#f4f0ff]/60', active);
                    opt.classList.toggle('border-slate-200', !active);
                    opt.classList.toggle('bg-slate-50/50', !active);

                    const iconWrap = opt.querySelector('span');
                    if (iconWrap) {
                        iconWrap.classList.toggle('bg-[#3b2670]', active);
                        iconWrap.classList.toggle('text-white', active);
                        iconWrap.classList.toggle('bg-white', !active);
                        iconWrap.classList.toggle('text-slate-600', !active);
                    }
                });

                comboBuilderCard?.classList.toggle('hidden', chosen !== 'combo');
                liveComboBox?.classList.toggle('hidden', chosen !== 'combo');
                if (liveTypeBadge) {
                    liveTypeBadge.textContent = chosen === 'combo' ? 'Combo' : 'Course';
                }
            });
        });

        // Title -> Live Preview
        titleInput?.addEventListener('input', () => {
            const val = titleInput.value.trim();
            if (liveTitle) {
                liveTitle.textContent = val || 'Course or Combo Title';
            }
        });

        // Custom Class, Batch & Course Mode Dropdowns
        const classDropdown = document.getElementById('course-class-dropdown');
        const classTrigger = document.getElementById('course-class-trigger');
        const classMenu = document.getElementById('course-class-menu');
        const classLabel = document.getElementById('course-class-label');
        const classInput = document.getElementById('course_class_id');
        const liveClassBadge = document.getElementById('live-preview-class-badge');

        const batchDropdown = document.getElementById('course-batch-dropdown');
        const batchTrigger = document.getElementById('course-batch-trigger');
        const batchMenu = document.getElementById('course-batch-menu');
        const batchLabel = document.getElementById('course-batch-label');
        const batchInput = document.getElementById('course_batch_id');
        const liveBatchBadge = document.getElementById('live-preview-batch-badge');

        const modeDropdown = document.getElementById('course-mode-dropdown');
        const modeTrigger = document.getElementById('course-mode-trigger');
        const modeMenu = document.getElementById('course-mode-menu');
        const modeLabel = document.getElementById('course-mode-label');

        classTrigger?.addEventListener('click', (e) => {
            e.stopPropagation();
            classMenu?.classList.toggle('hidden');
            batchMenu?.classList.add('hidden');
            modeMenu?.classList.add('hidden');
        });

        batchTrigger?.addEventListener('click', (e) => {
            e.stopPropagation();
            batchMenu?.classList.toggle('hidden');
            classMenu?.classList.add('hidden');
            modeMenu?.classList.add('hidden');
        });

        modeTrigger?.addEventListener('click', (e) => {
            e.stopPropagation();
            modeMenu?.classList.toggle('hidden');
            classMenu?.classList.add('hidden');
            batchMenu?.classList.add('hidden');
        });

        document.addEventListener('click', (e) => {
            if (classDropdown && !classDropdown.contains(e.target)) classMenu?.classList.add('hidden');
            if (batchDropdown && !batchDropdown.contains(e.target)) batchMenu?.classList.add('hidden');
            if (modeDropdown && !modeDropdown.contains(e.target)) modeMenu?.classList.add('hidden');
        });

        document.querySelectorAll('[data-course-class-option]').forEach((opt) => {
            opt.addEventListener('click', () => {
                const id = opt.getAttribute('data-id') || '';
                const name = opt.getAttribute('data-name') || '';
                if (classInput) classInput.value = id;
                if (classLabel) classLabel.textContent = name;
                if (liveClassBadge) liveClassBadge.textContent = name;
                classMenu?.classList.add('hidden');
            });
        });

        document.querySelectorAll('[data-course-batch-option]').forEach((opt) => {
            opt.addEventListener('click', () => {
                const id = opt.getAttribute('data-id') || '';
                const name = opt.getAttribute('data-name') || '';
                if (batchInput) batchInput.value = id;
                if (batchLabel) batchLabel.textContent = name;
                if (liveBatchBadge) liveBatchBadge.textContent = name;
                batchMenu?.classList.add('hidden');
            });
        });

        const modeOptions = document.querySelectorAll('[data-course-mode-option]');
        modeOptions.forEach((opt) => {
            opt.addEventListener('click', () => {
                const value = opt.getAttribute('data-value') || 'online';
                const label = opt.getAttribute('data-label') || 'Online';

                if (modeSelect) modeSelect.value = value;
                if (modeLabel) modeLabel.textContent = label;
                if (liveModeBadge) liveModeBadge.textContent = label;

                modeOptions.forEach((item) => {
                    const isSelected = item === opt;
                    item.classList.toggle('bg-[#f4f0ff]', isSelected);
                    item.classList.toggle('text-[#3b2670]', isSelected);
                    item.classList.toggle('text-slate-700', !isSelected);
                    item.querySelector('.course-mode-check')?.classList.toggle('hidden', !isSelected);
                });

                modeMenu?.classList.add('hidden');
            });
        });

        // Serialized Combo Course Items Builder (Type OR Quick Add)
        const comboContainer = document.getElementById('combo-items-container');
        const addComboBtn = document.getElementById('add-combo-item-btn');

        const syncComboItemsPreview = () => {
            if (!comboContainer) return;
            const rows = comboContainer.querySelectorAll('.combo-item-row');
            const items = [];

            rows.forEach((row, idx) => {
                const badge = row.querySelector('.combo-item-index');
                if (badge) badge.textContent = `#${idx + 1}`;
                const input = row.querySelector('.combo-item-input');
                const val = input ? input.value.trim() : '';
                if (val !== '') items.push(val);
            });

            if (liveComboList) {
                liveComboList.innerHTML = items.length > 0
                    ? items.map((t) => `<li class="rounded-lg border border-[#3b2670]/12 bg-white px-3 py-1.5 text-center shadow-sm">${t}</li>`).join('')
                    : '<li class="text-slate-400">Add courses below to preview...</li>';
            }
        };

        const createComboRow = (initialValue = '') => {
            if (!comboContainer) return null;
            const row = document.createElement('div');
            row.className = 'combo-item-row flex items-center gap-2.5';
            row.innerHTML = `
                <span class="combo-item-index grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#f4f0ff] font-mono text-xs font-bold text-[#3b2670]">
                    #1
                </span>
                <input
                    type="text"
                    name="combo_items[]"
                    value="${initialValue.replace(/"/g, '&quot;')}"
                    placeholder="Type course name (e.g., Bangla Basic To Pro)"
                    class="admin-input combo-item-input h-10 flex-1 rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm font-medium text-slate-800 placeholder:text-slate-400"
                >
                <button
                    type="button"
                    class="remove-combo-item-btn grid h-10 w-10 shrink-0 place-items-center rounded-xl border border-slate-200 text-slate-400 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600"
                    title="Remove course"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                </button>
            `;
            comboContainer.appendChild(row);
            bindComboRowEvents(row);
            syncComboItemsPreview();
            return row;
        };

        const bindComboRowEvents = (row) => {
            row.querySelector('.combo-item-input')?.addEventListener('input', syncComboItemsPreview);
            row.querySelector('.remove-combo-item-btn')?.addEventListener('click', () => {
                if (comboContainer && comboContainer.querySelectorAll('.combo-item-row').length > 1) {
                    row.remove();
                    syncComboItemsPreview();
                } else {
                    const input = row.querySelector('.combo-item-input');
                    if (input) input.value = '';
                    syncComboItemsPreview();
                }
            });
        };

        comboContainer?.querySelectorAll('.combo-item-row').forEach(bindComboRowEvents);
        syncComboItemsPreview();

        addComboBtn?.addEventListener('click', () => {
            const row = createComboRow('');
            row?.querySelector('.combo-item-input')?.focus();
        });

        document.querySelectorAll('[data-quick-add-course]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const courseTitle = btn.getAttribute('data-quick-add-course') || '';
                if (!courseTitle || !comboContainer) return;

                const emptyInput = Array.from(comboContainer.querySelectorAll('.combo-item-input'))
                    .find((inp) => inp.value.trim() === '');

                if (emptyInput) {
                    emptyInput.value = courseTitle;
                    syncComboItemsPreview();
                } else {
                    createComboRow(courseTitle);
                }
            });
        });

        // Pricing & Savings Live Updater
        const syncPricingPreview = () => {
            const reg = Math.max(0, Number(regularPriceInput?.value || 0));
            const rawSale = salePriceInput?.value;
            const sale = rawSale !== '' && rawSale !== undefined ? Math.max(0, Number(rawSale)) : reg;
            const savings = Math.max(0, reg - sale);
            const pct = reg > 0 && savings > 0 ? Math.round((savings / reg) * 100) : 0;

            if (discountPill) {
                discountPill.textContent = savings > 0
                    ? `Save ৳${savings.toLocaleString()} (${pct}% OFF)`
                    : 'No Discount';
            }
            if (liveSalePrice) liveSalePrice.textContent = `৳${sale.toLocaleString()}`;
            if (liveRegularPrice) {
                liveRegularPrice.textContent = `৳${reg.toLocaleString()}`;
                liveRegularPrice.classList.toggle('hidden', savings <= 0);
            }
            if (liveSaveText) {
                liveSaveText.textContent = savings > 0 ? `Save ৳${savings.toLocaleString()}` : '';
            }
        };

        regularPriceInput?.addEventListener('input', syncPricingPreview);
        salePriceInput?.addEventListener('input', syncPricingPreview);
        syncPricingPreview();

        // Billing Type Live Label & Suffix Updater
        const billingTypeInputs = document.querySelectorAll('input[name="billing_type"]');
        const regularPriceLabel = document.getElementById('course-regular-price-label');
        const salePriceLabel = document.getElementById('course-sale-price-label');
        const liveBillingSuffix = document.getElementById('live-preview-billing-suffix');

        const syncBillingTypeUI = () => {
            const checkedBilling = document.querySelector('input[name="billing_type"]:checked');
            const isMonthly = checkedBilling && checkedBilling.value === 'monthly';
            if (regularPriceLabel) {
                regularPriceLabel.textContent = isMonthly ? 'Monthly Regular Fee (৳)' : 'Regular Price (৳)';
            }
            if (salePriceLabel) {
                salePriceLabel.textContent = isMonthly ? 'Monthly Offer Fee (৳)' : 'Offer / Sale Price (৳)';
            }
            if (liveBillingSuffix) {
                liveBillingSuffix.classList.toggle('hidden', !isMonthly);
            }
        };

        if (billingTypeInputs.length > 0) {
            billingTypeInputs.forEach((radio) => {
                radio.addEventListener('change', syncBillingTypeUI);
            });
            syncBillingTypeUI();
        }

        // Thumbnail Upload Live Preview
        thumbInput?.addEventListener('change', (e) => {
            const file = e.target.files && e.target.files[0];
            if (!file) return;
            if (thumbFilename) thumbFilename.textContent = file.name;
            const reader = new FileReader();
            reader.onload = (ev) => {
                if (liveThumb && ev.target?.result) {
                    liveThumb.src = ev.target.result;
                    liveThumb.classList.remove('hidden');
                    liveThumbPlaceholder?.classList.add('hidden');
                }
            };
            reader.readAsDataURL(file);
        });
    }

    // 12. Course Instructor Assignment Module (Modal, Course Preview Strip, Card Grid Search & Multi-Select)
    const assignForm = document.getElementById('assign-instructors-form');
    const assignModal = document.getElementById('assign-instructors-modal');
    const openAssignModalBtn = document.getElementById('open-assign-modal-btn');
    const closeAssignModalBtn = document.getElementById('close-assign-modal-btn');
    const assignTableWrapper = document.getElementById('assign-table-wrapper');
    const assignSearchInput = document.getElementById('assign-realtime-search');
    const assignTypeTabs = document.querySelectorAll('[data-assign-type-filter]');
    const assignCountBadge = document.getElementById('assign-count-badge');
    const assignSearchSpinner = document.getElementById('assign-search-spinner');

    if (assignForm) {
        const assignFormMethod = document.getElementById('assign-form-method');
        const assignFormTitle = document.getElementById('assign-form-title');
        const assignFormSubtitle = document.getElementById('assign-form-subtitle');
        const assignFormSubmitText = document.getElementById('assign-form-submit-text');
        const assignFormCancel = document.getElementById('assign-form-cancel');

        const courseDropdown = document.getElementById('assign-course-dropdown');
        const courseTrigger = document.getElementById('assign-course-trigger');
        const courseMenu = document.getElementById('assign-course-menu');
        const courseLabel = document.getElementById('assign-course-label');
        const courseIdInput = document.getElementById('assign_course_id');
        const courseMenuSearch = document.getElementById('assign-course-dropdown-search');
        const courseOptions = document.querySelectorAll('[data-assign-course-option]');

        const previewBox = document.getElementById('assign-selected-course-preview');
        const previewThumb = document.getElementById('assign-preview-thumb');
        const previewThumbIcon = document.getElementById('assign-preview-thumb-icon');
        const previewType = document.getElementById('assign-preview-type');
        const previewMode = document.getElementById('assign-preview-mode');
        const previewClass = document.getElementById('assign-preview-class');
        const previewBatch = document.getElementById('assign-preview-batch');
        const previewTitle = document.getElementById('assign-preview-title');

        const instructorFilter = document.getElementById('assign-instructor-filter');
        const instructorItems = document.querySelectorAll('[data-assign-instructor-item]');
        const instructorCheckboxes = document.querySelectorAll('[data-assign-instructor-checkbox]');
        const selectedCountBadge = document.getElementById('assign-selected-count');

        const openAssignModal = () => {
            if (!assignModal) return;
            assignModal.classList.remove('hidden');
            assignModal.classList.add('flex');
        };

        const closeAssignModal = () => {
            if (!assignModal) return;
            assignModal.classList.add('hidden');
            assignModal.classList.remove('flex');
            courseMenu?.classList.add('hidden');
        };

        const syncSelectedInstructorsUI = () => {
            let count = 0;
            instructorCheckboxes.forEach((cb) => {
                const label = cb.closest('[data-assign-instructor-item]');
                if (cb.checked) count += 1;
                if (label) {
                    label.classList.toggle('border-[#3b2670]/45', cb.checked);
                    label.classList.toggle('bg-[#f4f0ff]/60', cb.checked);
                    label.classList.toggle('border-slate-200/80', !cb.checked);
                    label.classList.toggle('bg-slate-50/60', !cb.checked);
                }
            });
            if (selectedCountBadge) {
                selectedCountBadge.textContent = `${count} Selected`;
            }
        };

        const setCheckedInstructors = (ids = []) => {
            const idSet = new Set((ids || []).map((id) => String(id)));
            instructorCheckboxes.forEach((cb) => {
                cb.checked = idSet.has(String(cb.value));
            });
            syncSelectedInstructorsUI();
        };

        const updateCoursePreviewStrip = (meta = null) => {
            if (!previewBox) return;
            if (!meta || !meta.id) {
                previewBox.classList.add('hidden');
                previewBox.classList.remove('flex');
                return;
            }

            if (previewTitle) previewTitle.textContent = meta.title || '';
            if (previewType) previewType.textContent = meta.type || 'Course';
            if (previewMode) previewMode.textContent = meta.mode || 'Online';
            if (previewClass) previewClass.textContent = meta.className || '—';
            if (previewBatch) previewBatch.textContent = meta.batchName || '—';

            if (meta.thumb && previewThumb) {
                previewThumb.src = meta.thumb;
                previewThumb.classList.remove('hidden');
                previewThumbIcon?.classList.add('hidden');
            } else if (previewThumb) {
                previewThumb.src = '';
                previewThumb.classList.add('hidden');
                previewThumbIcon?.classList.remove('hidden');
            }

            previewBox.classList.remove('hidden');
            previewBox.classList.add('flex');
        };

        const selectAssignCourse = (id, title, meta = null) => {
            if (courseIdInput) courseIdInput.value = id || '';
            if (courseLabel) {
                courseLabel.textContent = title || 'Choose Course or Combo...';
            }
            courseOptions.forEach((opt) => {
                const isSelected = String(opt.getAttribute('data-id') || '') === String(id || '');
                opt.classList.toggle('bg-[#f4f0ff]', isSelected);
                opt.classList.toggle('text-[#3b2670]', isSelected);
                opt.querySelector('.assign-course-check')?.classList.toggle('hidden', !isSelected);
            });
            updateCoursePreviewStrip(meta);
        };

        const resetAssignForm = () => {
            const storeUrl = assignForm.getAttribute('data-store-url') || '';
            if (storeUrl) assignForm.setAttribute('action', storeUrl);
            if (assignFormMethod) assignFormMethod.value = 'POST';
            if (assignFormTitle) assignFormTitle.textContent = 'Assign Instructors';
            if (assignFormSubtitle) assignFormSubtitle.textContent = 'Select a course or combo and assign multiple teachers';
            if (assignFormSubmitText) assignFormSubmitText.textContent = 'Save Assignment';
            if (instructorFilter) {
                instructorFilter.value = '';
                instructorItems.forEach((item) => item.classList.remove('hidden'));
            }
            selectAssignCourse('', '', null);
            setCheckedInstructors([]);
        };

        openAssignModalBtn?.addEventListener('click', () => {
            resetAssignForm();
            openAssignModal();
        });

        closeAssignModalBtn?.addEventListener('click', closeAssignModal);
        assignFormCancel?.addEventListener('click', closeAssignModal);
        assignModal?.addEventListener('click', (e) => {
            if (e.target === assignModal) closeAssignModal();
        });

        courseTrigger?.addEventListener('click', (e) => {
            e.stopPropagation();
            courseMenu?.classList.toggle('hidden');
            if (!courseMenu?.classList.contains('hidden')) {
                setTimeout(() => courseMenuSearch?.focus(), 50);
            }
        });

        courseMenuSearch?.addEventListener('click', (e) => e.stopPropagation());
        courseMenuSearch?.addEventListener('input', () => {
            const q = courseMenuSearch.value.trim().toLowerCase();
            courseOptions.forEach((opt) => {
                const text = opt.getAttribute('data-search-text') || '';
                opt.classList.toggle('hidden', q !== '' && !text.includes(q));
            });
        });

        document.addEventListener('click', (e) => {
            if (courseDropdown && !courseDropdown.contains(e.target)) {
                courseMenu?.classList.add('hidden');
            }
        });

        courseOptions.forEach((opt) => {
            opt.addEventListener('click', () => {
                const id = opt.getAttribute('data-id') || '';
                const title = opt.getAttribute('data-title') || '';
                let assignedIds = [];
                try {
                    assignedIds = JSON.parse(opt.getAttribute('data-assigned-ids') || '[]');
                } catch (err) {
                    assignedIds = [];
                }

                selectAssignCourse(id, title, {
                    id,
                    title,
                    type: opt.getAttribute('data-type') || 'Course',
                    mode: opt.getAttribute('data-mode') || 'Online',
                    className: opt.getAttribute('data-class') || '—',
                    batchName: opt.getAttribute('data-batch') || '—',
                    thumb: opt.getAttribute('data-thumb') || '',
                });
                setCheckedInstructors(assignedIds);
                courseMenu?.classList.add('hidden');
            });
        });

        instructorCheckboxes.forEach((cb) => {
            cb.addEventListener('change', syncSelectedInstructorsUI);
        });
        syncSelectedInstructorsUI();

        instructorFilter?.addEventListener('input', () => {
            const q = instructorFilter.value.trim().toLowerCase();
            instructorItems.forEach((item) => {
                const text = item.getAttribute('data-search-text') || '';
                item.classList.toggle('hidden', q !== '' && !text.includes(q));
            });
        });

        const bindAssignEditButtons = () => {
            document.querySelectorAll('[data-edit-assignment]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const updateUrl = btn.getAttribute('data-update-url') || '';
                    const courseId = btn.getAttribute('data-course-id') || '';
                    const courseTitle = btn.getAttribute('data-course-title') || '';
                    let instructorIds = [];
                    try {
                        instructorIds = JSON.parse(btn.getAttribute('data-instructor-ids') || '[]');
                    } catch (err) {
                        instructorIds = [];
                    }

                    if (updateUrl) assignForm.setAttribute('action', updateUrl);
                    if (assignFormMethod) assignFormMethod.value = 'PUT';
                    if (assignFormTitle) assignFormTitle.textContent = 'Update Assignment';
                    if (assignFormSubtitle) assignFormSubtitle.textContent = 'Modify assigned instructors for this course';
                    if (assignFormSubmitText) assignFormSubmitText.textContent = 'Update Assignment';

                    selectAssignCourse(courseId, courseTitle, {
                        id: courseId,
                        title: courseTitle,
                        type: btn.getAttribute('data-course-type') || 'Course',
                        mode: btn.getAttribute('data-course-mode') || 'Online',
                        className: btn.getAttribute('data-course-class') || '—',
                        batchName: btn.getAttribute('data-course-batch') || '—',
                        thumb: btn.getAttribute('data-course-thumb') || '',
                    });
                    setCheckedInstructors(instructorIds);
                    openAssignModal();
                });
            });
        };

        bindAssignEditButtons();

        if (assignSearchInput && assignTableWrapper) {
            let activeAssignType = new URLSearchParams(window.location.search).get('type') || 'all';
            let assignSearchTimeout = null;
            let assignFetchController = null;

            const fetchAssignTable = () => {
                const query = assignSearchInput.value.trim();
                const baseUrl = assignSearchInput.getAttribute('data-search-url') || window.location.pathname;
                const url = new URL(baseUrl, window.location.origin);

                if (query !== '') {
                    url.searchParams.set('search', query);
                }
                if (activeAssignType !== 'all') {
                    url.searchParams.set('type', activeAssignType);
                }

                if (assignFetchController) {
                    assignFetchController.abort();
                }
                assignFetchController = new AbortController();

                if (assignSearchSpinner) {
                    assignSearchSpinner.classList.remove('hidden');
                    assignSearchSpinner.classList.add('flex');
                }

                fetch(url.toString(), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    signal: assignFetchController.signal,
                })
                    .then((res) => (res.ok ? res.text() : null))
                    .then((html) => {
                        if (!html) return;
                        const doc = new DOMParser().parseFromString(html, 'text/html');
                        const newWrapper = doc.getElementById('assign-table-wrapper');
                        const newBadge = doc.getElementById('assign-count-badge');

                        if (newWrapper) {
                            assignTableWrapper.innerHTML = newWrapper.innerHTML;
                        }
                        if (newBadge && assignCountBadge) {
                            assignCountBadge.textContent = newBadge.textContent;
                        }

                        window.history.replaceState({}, '', url.toString());
                        bindAssignEditButtons();

                        if (typeof lucide !== 'undefined') {
                            lucide.createIcons();
                        }
                    })
                    .catch(() => {
                        // Ignore abort errors
                    })
                    .finally(() => {
                        if (assignSearchSpinner) {
                            assignSearchSpinner.classList.add('hidden');
                            assignSearchSpinner.classList.remove('flex');
                        }
                    });
            };

            assignSearchInput.addEventListener('input', () => {
                const lowerQuery = assignSearchInput.value.trim().toLowerCase();
                assignTableWrapper.querySelectorAll('[data-assign-row]').forEach((row) => {
                    const rowType = row.getAttribute('data-assign-type') || '';
                    const rowText = row.getAttribute('data-search-text') || '';
                    const matchesType = activeAssignType === 'all' || rowType === activeAssignType;
                    const matchesSearch = lowerQuery === '' || rowText.includes(lowerQuery);
                    row.classList.toggle('hidden', !(matchesType && matchesSearch));
                });

                if (assignSearchTimeout) clearTimeout(assignSearchTimeout);
                assignSearchTimeout = setTimeout(fetchAssignTable, 220);
            });

            assignTypeTabs.forEach((tab) => {
                tab.addEventListener('click', () => {
                    activeAssignType = tab.getAttribute('data-assign-type-filter') || 'all';
                    assignTypeTabs.forEach((btn) => {
                        const isActive = btn === tab;
                        btn.classList.toggle('bg-[#3b2670]', isActive);
                        btn.classList.toggle('text-white', isActive);
                        btn.classList.toggle('shadow-sm', isActive);
                        btn.classList.toggle('text-slate-600', !isActive);
                    });
                    fetchAssignTable();
                });
            });
        }
    }

    // 13. Students Module: Real-Time Search, Status Tabs, Modals & Form Helpers
    const studentSearchInput = document.getElementById('student-realtime-search');
    const studentTableWrapper = document.getElementById('student-table-wrapper');
    const studentCountBadge = document.getElementById('student-count-badge');
    const studentSearchSpinner = document.getElementById('student-search-spinner');
    const studentStatusTabs = document.querySelectorAll('[data-student-status-filter]');

    let activeStudentStatus = 'all';
    studentStatusTabs.forEach((tab) => {
        if (tab.classList.contains('bg-[#3b2670]')) {
            activeStudentStatus = tab.getAttribute('data-student-status-filter') || 'all';
        }
    });

    if (studentSearchInput && studentTableWrapper) {
        let studentSearchTimer = null;

        const filterStudentRowsLocally = () => {
            const term = studentSearchInput.value.trim().toLowerCase();
            studentTableWrapper.querySelectorAll('[data-student-row]').forEach((row) => {
                const rowStatus = row.getAttribute('data-student-status') || '';
                const haystack = row.getAttribute('data-search-text') || '';
                const matchesStatus = activeStudentStatus === 'all' || rowStatus === activeStudentStatus;
                const matchesTerm = term === '' || haystack.includes(term);
                row.classList.toggle('hidden', !(matchesStatus && matchesTerm));
            });
        };

        const fetchStudentsTable = async () => {
            const baseUrl = studentSearchInput.getAttribute('data-search-url');
            if (!baseUrl) return;

            const url = new URL(baseUrl, window.location.origin);
            const term = studentSearchInput.value.trim();

            if (term !== '') {
                url.searchParams.set('search', term);
            } else {
                url.searchParams.delete('search');
            }

            if (activeStudentStatus && activeStudentStatus !== 'all') {
                url.searchParams.set('status', activeStudentStatus);
            } else {
                url.searchParams.delete('status');
            }

            if (studentSearchSpinner) {
                studentSearchSpinner.classList.remove('hidden');
            }

            try {
                const response = await fetch(url.toString(), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                });
                if (!response.ok) return;

                const html = await response.text();
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const nextWrapper = doc.getElementById('student-table-wrapper');
                const nextBadge = doc.getElementById('student-count-badge');

                if (nextWrapper) {
                    studentTableWrapper.innerHTML = nextWrapper.innerHTML;
                }
                if (nextBadge && studentCountBadge) {
                    studentCountBadge.textContent = nextBadge.textContent;
                }

                window.history.replaceState({}, '', url.toString());
                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }
            } catch (e) {
                // Keep local filtered view on transient error
            } finally {
                if (studentSearchSpinner) {
                    studentSearchSpinner.classList.add('hidden');
                }
            }
        };

        studentSearchInput.addEventListener('input', () => {
            filterStudentRowsLocally();
            clearTimeout(studentSearchTimer);
            studentSearchTimer = setTimeout(fetchStudentsTable, 260);
        });

        studentStatusTabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                activeStudentStatus = tab.getAttribute('data-student-status-filter') || 'all';
                studentStatusTabs.forEach((btn) => {
                    const isActive = btn === tab;
                    btn.classList.toggle('bg-[#3b2670]', isActive);
                    btn.classList.toggle('text-white', isActive);
                    btn.classList.toggle('shadow-sm', isActive);
                    btn.classList.toggle('text-slate-600', !isActive);
                });
                filterStudentRowsLocally();
                fetchStudentsTable();
            });
        });
    }

    // Student Quick Enroll & Quick Payment Modals (Event Delegation)
    const enrollModal = document.getElementById('student-enroll-modal');
    const enrollForm = document.getElementById('student-enroll-form');
    const enrollStudentName = document.getElementById('enroll-modal-student-name');
    const enrollTotalFeeBadge = document.getElementById('enroll-modal-total-fee');
    const enrollDropdownTrigger = document.getElementById('enroll-dropdown-trigger');
    const enrollDropdownMenu = document.getElementById('enroll-dropdown-menu');
    const enrollDropdownChevron = document.getElementById('enroll-dropdown-chevron');
    const enrollDropdownSearch = document.getElementById('enroll-dropdown-search');
    const enrollSelectedSummary = document.getElementById('enroll-selected-summary');
    const enrollSelectedChips = document.getElementById('enroll-selected-chips');

    const paymentModal = document.getElementById('student-payment-modal');
    const paymentForm = document.getElementById('student-payment-form');
    const paymentStudentName = document.getElementById('payment-modal-student-name');
    const paymentEnrollmentSelect = document.getElementById('payment-modal-enrollment-select');
    const paymentAmountInput = document.getElementById('payment-modal-amount-input');
    const paymentMonthInput = document.getElementById('payment-modal-month');

    const monthlyLedgerModal = document.getElementById('student-monthly-ledger-modal');
    const mlCourseTitle = document.getElementById('ml-course-title');
    const mlStudentName = document.getElementById('ml-student-name');
    const mlMonthlyFee = document.getElementById('ml-monthly-fee');
    const mlSummaryPills = document.getElementById('ml-summary-pills');
    const mlCalendarYear = document.getElementById('ml-calendar-year');
    const mlPrevYearBtn = document.getElementById('ml-prev-year');
    const mlNextYearBtn = document.getElementById('ml-next-year');
    const mlCalendarGrid = document.getElementById('ml-calendar-grid');
    const mlLedgerList = document.getElementById('ml-ledger-list');
    const mlSelectedMonthLabel = document.getElementById('ml-selected-month-label');
    const mlSelectedMonthStatus = document.getElementById('ml-selected-month-status');
    const mlPaymentForm = document.getElementById('ml-payment-form');
    const mlFormEnrollmentId = document.getElementById('ml-form-enrollment-id');
    const mlFormPaymentMonth = document.getElementById('ml-form-payment-month');
    const mlFormAmount = document.getElementById('ml-form-amount');
    const mlPayBtnText = document.getElementById('ml-pay-btn-text');
    const mlSkipForm = document.getElementById('ml-skip-form');
    const mlSkipMonthInput = document.getElementById('ml-skip-month-input');
    const mlSkipBtn = document.getElementById('ml-skip-btn');
    const mlSkipBtnText = document.getElementById('ml-skip-btn-text');

    const MONTH_NAMES = [
        'January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December',
    ];
    const MONTH_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

    let mlState = {
        year: new Date().getFullYear(),
        selectedYm: '',
        enrolledYm: '',
        currentYm: '',
        monthlyFee: 0,
        ledgerMap: {},
        ledgerList: [],
    };

    const setEnrollDropdownOpen = (isOpen) => {
        if (!enrollDropdownMenu) return;
        enrollDropdownMenu.classList.toggle('hidden', !isOpen);
        if (enrollDropdownTrigger) {
            enrollDropdownTrigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        }
        if (enrollDropdownChevron) {
            enrollDropdownChevron.classList.toggle('rotate-180', isOpen);
        }
    };

    const closeStudentModals = () => {
        [enrollModal, paymentModal, monthlyLedgerModal].forEach((modal) => {
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        });
    };

    const getMonthMeta = (ym) => {
        if (mlState.ledgerMap[ym]) {
            return mlState.ledgerMap[ym];
        }
        const [yrStr, moStr] = ym.split('-');
        const moIdx = Math.max(0, Math.min(11, parseInt(moStr, 10) - 1));
        const monthLabel = `${MONTH_NAMES[moIdx]} ${yrStr}`;
        const shortLabel = `${MONTH_SHORT[moIdx]} ${yrStr}`;

        if (mlState.enrolledYm && ym < mlState.enrolledYm) {
            return { month: monthLabel, short_month: shortLabel, ym, fee: 0, paid: 0, due: 0, status: 'before_enroll' };
        }
        if (mlState.currentYm && ym > mlState.currentYm) {
            return { month: monthLabel, short_month: shortLabel, ym, fee: mlState.monthlyFee, paid: 0, due: 0, status: 'upcoming' };
        }
        return { month: monthLabel, short_month: shortLabel, ym, fee: mlState.monthlyFee, paid: 0, due: mlState.monthlyFee, status: 'due' };
    };

    const selectLedgerMonth = (ym) => {
        mlState.selectedYm = ym;
        const meta = getMonthMeta(ym);

        if (mlSelectedMonthLabel) {
            mlSelectedMonthLabel.textContent = meta.month;
        }
        if (mlFormPaymentMonth) {
            mlFormPaymentMonth.value = meta.month;
        }
        if (mlSkipMonthInput) {
            mlSkipMonthInput.value = meta.month;
        }
        if (mlPayBtnText) {
            mlPayBtnText.textContent = `Collect Fee for ${meta.month}`;
        }
        if (mlFormAmount) {
            mlFormAmount.value = String(meta.due > 0 ? meta.due : (mlState.monthlyFee || ''));
        }

        if (mlSelectedMonthStatus) {
            const statusStyles = {
                paid: { text: 'Paid', cls: 'rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-bold text-emerald-700 ring-1 ring-emerald-200' },
                due: { text: `Due ৳${Number(meta.due).toLocaleString()}`, cls: 'rounded-full bg-rose-50 px-2.5 py-0.5 text-xs font-bold text-rose-700 ring-1 ring-rose-200' },
                partial: { text: `Partial • Due ৳${Number(meta.due).toLocaleString()}`, cls: 'rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-bold text-amber-700 ring-1 ring-amber-200' },
                skipped: { text: 'Off / Skipped', cls: 'rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-bold text-slate-600 ring-1 ring-slate-200' },
                upcoming: { text: 'Upcoming Month', cls: 'rounded-full bg-[#f4f0ff] px-2.5 py-0.5 text-xs font-bold text-[#3b2670]' },
                before_enroll: { text: 'Pre-Enrollment', cls: 'rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-500' },
            };
            const st = statusStyles[meta.status] || statusStyles.due;
            mlSelectedMonthStatus.textContent = st.text;
            mlSelectedMonthStatus.className = st.cls;
        }

        if (mlSkipBtnText && mlSkipBtn) {
            const isSkipped = meta.status === 'skipped';
            mlSkipBtnText.textContent = isSkipped
                ? `Restore ${meta.short_month} to Billing`
                : `Mark ${meta.short_month} as Off / Skipped`;
            mlSkipBtn.classList.toggle('bg-[#f4f0ff]', isSkipped);
            mlSkipBtn.classList.toggle('text-[#3b2670]', isSkipped);
            mlSkipBtn.classList.toggle('border-[#3b2670]/30', isSkipped);
        }

        renderMonthlyCalendarGrid();
        renderMonthlyLedgerRows();
    };

    const renderMonthlyCalendarGrid = () => {
        if (!mlCalendarGrid || !mlCalendarYear) return;
        mlCalendarYear.textContent = String(mlState.year);
        mlCalendarGrid.innerHTML = '';

        for (let m = 0; m < 12; m++) {
            const ym = `${mlState.year}-${String(m + 1).padStart(2, '0')}`;
            const meta = getMonthMeta(ym);
            const isSelected = ym === mlState.selectedYm;

            const btn = document.createElement('button');
            btn.type = 'button';

            let palette = 'border-slate-200 bg-white text-slate-700 hover:border-[#3b2670]/40';
            let badgeText = `৳${Number(mlState.monthlyFee).toLocaleString()}`;
            let badgeCls = 'text-slate-400';

            if (meta.status === 'paid') {
                palette = 'border-emerald-200 bg-emerald-50/80 text-emerald-900 hover:border-emerald-400';
                badgeText = `✓ ৳${Number(meta.paid).toLocaleString()}`;
                badgeCls = 'text-emerald-700 font-bold';
            } else if (meta.status === 'due') {
                palette = 'border-rose-200 bg-rose-50/80 text-rose-900 hover:border-rose-400';
                badgeText = `Due ৳${Number(meta.due).toLocaleString()}`;
                badgeCls = 'text-rose-600 font-bold';
            } else if (meta.status === 'partial') {
                palette = 'border-amber-200 bg-amber-50/80 text-amber-900 hover:border-amber-400';
                badgeText = `Due ৳${Number(meta.due).toLocaleString()}`;
                badgeCls = 'text-amber-700 font-bold';
            } else if (meta.status === 'skipped') {
                palette = 'border-slate-200 bg-slate-100/90 text-slate-500 hover:border-slate-400';
                badgeText = '⏸ Off';
                badgeCls = 'text-slate-500 font-semibold';
            } else if (meta.status === 'before_enroll') {
                palette = 'border-slate-100 bg-slate-50/40 text-slate-400 hover:border-slate-300';
                badgeText = '—';
                badgeCls = 'text-slate-300';
            }

            const selectedRing = isSelected ? 'ring-2 ring-[#3b2670] ring-offset-1 shadow-sm' : '';
            btn.className = `flex flex-col items-start rounded-xl border p-2.5 text-left transition ${palette} ${selectedRing}`;
            btn.innerHTML = `
                <span class="font-display text-xs font-bold">${MONTH_SHORT[m]}</span>
                <span class="mt-1 text-[10px] ${badgeCls}">${badgeText}</span>
            `;
            btn.addEventListener('click', () => selectLedgerMonth(ym));
            mlCalendarGrid.appendChild(btn);
        }
    };

    const renderMonthlyLedgerRows = () => {
        if (!mlLedgerList) return;
        mlLedgerList.innerHTML = '';

        if (mlState.ledgerList.length === 0) {
            mlLedgerList.innerHTML = '<tr><td colspan="6" class="px-4 py-6 text-center text-xs text-slate-400">No monthly billing entries yet.</td></tr>';
            return;
        }

        mlState.ledgerList.forEach((row) => {
            const tr = document.createElement('tr');
            const isSelected = row.ym === mlState.selectedYm;
            tr.className = `transition ${isSelected ? 'bg-[#f4f0ff]/60' : 'hover:bg-slate-50/70'}`;

            const statusBadgeMap = {
                paid: '<span class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700">Paid</span>',
                due: '<span class="inline-flex items-center rounded-full bg-rose-50 px-2 py-0.5 text-[10px] font-bold text-rose-600">Due</span>',
                partial: '<span class="inline-flex items-center rounded-full bg-amber-50 px-2 py-0.5 text-[10px] font-bold text-amber-700">Partial</span>',
                skipped: '<span class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600">Off / Skipped</span>',
            };

            tr.innerHTML = `
                <td class="px-4 py-2.5 font-bold text-slate-800">${row.month}</td>
                <td class="px-4 py-2.5 tabular-nums text-slate-600">৳${Number(row.fee || 0).toLocaleString()}</td>
                <td class="px-4 py-2.5 font-bold tabular-nums text-emerald-700">৳${Number(row.paid || 0).toLocaleString()}</td>
                <td class="px-4 py-2.5 font-bold tabular-nums ${row.due > 0 ? 'text-rose-600' : 'text-slate-400'}">৳${Number(row.due || 0).toLocaleString()}</td>
                <td class="px-4 py-2.5">${statusBadgeMap[row.status] || statusBadgeMap.due}</td>
                <td class="px-4 py-2.5 text-right">
                    <button type="button" class="rounded-lg border border-[#3b2670]/25 bg-white px-2.5 py-1 text-[11px] font-bold text-[#3b2670] hover:bg-[#3b2670] hover:text-white">
                        ${isSelected ? 'Selected' : (row.due > 0 ? 'Pay / Skip' : 'Select')}
                    </button>
                </td>
            `;

            tr.querySelector('button')?.addEventListener('click', () => {
                const yr = parseInt(String(row.ym).split('-')[0], 10);
                if (!Number.isNaN(yr)) {
                    mlState.year = yr;
                }
                selectLedgerMonth(row.ym);
            });

            mlLedgerList.appendChild(tr);
        });
    };

    if (mlPrevYearBtn) {
        mlPrevYearBtn.addEventListener('click', () => {
            mlState.year -= 1;
            renderMonthlyCalendarGrid();
        });
    }

    if (mlNextYearBtn) {
        mlNextYearBtn.addEventListener('click', () => {
            mlState.year += 1;
            renderMonthlyCalendarGrid();
        });
    }

    if (monthlyLedgerModal) {
        monthlyLedgerModal.addEventListener('click', (e) => {
            if (e.target === monthlyLedgerModal) {
                closeStudentModals();
            }
        });
    }

    const updateEnrollModalTotalFee = () => {
        if (!enrollModal || !enrollTotalFeeBadge) return;
        let total = 0;
        const selectedItems = [];

        enrollModal.querySelectorAll('[data-enroll-course-checkbox]').forEach((cb) => {
            if (!cb.disabled && cb.checked) {
                total += parseInt(cb.getAttribute('data-price') || '0', 10) || 0;
                selectedItems.push(cb.getAttribute('data-course-title') || 'Course');
            }
        });

        enrollTotalFeeBadge.textContent = `Selected Fee: ৳${total.toLocaleString()}`;

        if (enrollSelectedSummary) {
            if (selectedItems.length > 0) {
                enrollSelectedSummary.textContent = `${selectedItems.length} Course(s) / Combo(s) selected`;
                enrollSelectedSummary.classList.remove('text-slate-600');
                enrollSelectedSummary.classList.add('text-[#3b2670]');
            } else {
                enrollSelectedSummary.textContent = 'Choose active courses or combos...';
                enrollSelectedSummary.classList.add('text-slate-600');
                enrollSelectedSummary.classList.remove('text-[#3b2670]');
            }
        }

        if (enrollSelectedChips) {
            enrollSelectedChips.innerHTML = '';
            if (selectedItems.length > 0) {
                enrollSelectedChips.classList.remove('hidden');
                enrollSelectedChips.classList.add('flex');
                selectedItems.forEach((title) => {
                    const chip = document.createElement('span');
                    chip.className = 'inline-flex items-center rounded-lg bg-[#f4f0ff] px-2.5 py-1 text-[11px] font-bold text-[#3b2670] ring-1 ring-[#3b2670]/15';
                    chip.textContent = title;
                    enrollSelectedChips.appendChild(chip);
                });
            } else {
                enrollSelectedChips.classList.add('hidden');
                enrollSelectedChips.classList.remove('flex');
            }
        }
    };

    if (enrollDropdownTrigger && enrollDropdownMenu) {
        enrollDropdownTrigger.addEventListener('click', () => {
            const isCurrentlyOpen = !enrollDropdownMenu.classList.contains('hidden');
            setEnrollDropdownOpen(!isCurrentlyOpen);
        });
    }

    if (enrollDropdownSearch && enrollModal) {
        enrollDropdownSearch.addEventListener('input', () => {
            const term = enrollDropdownSearch.value.trim().toLowerCase();
            enrollModal.querySelectorAll('[data-enroll-course-item]').forEach((item) => {
                const text = item.getAttribute('data-course-search') || '';
                item.classList.toggle('hidden', term !== '' && !text.includes(term));
            });
        });
    }

    if (enrollModal) {
        enrollModal.addEventListener('change', (e) => {
            if (e.target.matches('[data-enroll-course-checkbox]')) {
                updateEnrollModalTotalFee();
            }
        });

        enrollModal.addEventListener('click', (e) => {
            if (e.target === enrollModal) {
                closeStudentModals();
            }
        });
    }

    if (paymentModal) {
        paymentModal.addEventListener('click', (e) => {
            if (e.target === paymentModal) {
                closeStudentModals();
            }
        });
    }

    if (paymentEnrollmentSelect && paymentAmountInput) {
        paymentEnrollmentSelect.addEventListener('change', () => {
            const selectedOpt = paymentEnrollmentSelect.options[paymentEnrollmentSelect.selectedIndex];
            const due = parseInt(selectedOpt?.getAttribute('data-due') || '0', 10) || 0;
            const monthlyFee = parseInt(selectedOpt?.getAttribute('data-monthly-fee') || '0', 10) || 0;
            if (due > 0) {
                paymentAmountInput.value = String(due);
            } else if (monthlyFee > 0) {
                paymentAmountInput.value = String(monthlyFee);
            }
        });
    }

    document.addEventListener('click', (e) => {
        const closeTrigger = e.target.closest('[data-close-student-modals]');
        if (closeTrigger) {
            closeStudentModals();
            return;
        }

        const enrollBtn = e.target.closest('[data-open-quick-enroll]');
        if (enrollBtn && enrollModal && enrollForm) {
            const enrollUrl = enrollBtn.getAttribute('data-enroll-url') || '#';
            const studentName = enrollBtn.getAttribute('data-student-name') || 'Student';
            let enrolledIds = [];
            try {
                enrolledIds = JSON.parse(enrollBtn.getAttribute('data-enrolled-ids') || '[]').map((id) => Number(id));
            } catch (err) {
                enrolledIds = [];
            }

            enrollForm.reset();
            enrollForm.setAttribute('action', enrollUrl);
            if (enrollStudentName) {
                enrollStudentName.textContent = studentName;
            }
            if (enrollDropdownSearch) {
                enrollDropdownSearch.value = '';
            }
            setEnrollDropdownOpen(true);

            enrollModal.querySelectorAll('[data-enroll-course-item]').forEach((item) => {
                const courseId = Number(item.getAttribute('data-course-id') || '0');
                const cb = item.querySelector('[data-enroll-course-checkbox]');
                const badge = item.querySelector('[data-already-enrolled-badge]');
                const isAlreadyEnrolled = enrolledIds.includes(courseId);

                item.classList.remove('hidden');
                if (cb) {
                    cb.checked = isAlreadyEnrolled;
                    cb.disabled = isAlreadyEnrolled;
                }
                if (badge) {
                    badge.classList.toggle('hidden', !isAlreadyEnrolled);
                }
                item.classList.toggle('opacity-60', isAlreadyEnrolled);
            });

            updateEnrollModalTotalFee();
            enrollModal.classList.remove('hidden');
            enrollModal.classList.add('flex');
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
            return;
        }

        const mlBtn = e.target.closest('[data-open-monthly-ledger]');
        if (mlBtn && monthlyLedgerModal) {
            const studentName = mlBtn.getAttribute('data-student-name') || 'Student';
            const courseTitle = mlBtn.getAttribute('data-course-title') || 'Monthly Course';
            const enrollmentId = mlBtn.getAttribute('data-enrollment-id') || '';
            const monthlyFee = parseInt(mlBtn.getAttribute('data-monthly-fee') || '0', 10) || 0;
            const enrolledYm = mlBtn.getAttribute('data-enrolled-ym') || '';
            const currentYm = mlBtn.getAttribute('data-current-ym') || '';
            const paymentUrl = mlBtn.getAttribute('data-payment-url') || '#';
            const skipUrl = mlBtn.getAttribute('data-skip-url') || '#';

            let ledger = [];
            try {
                ledger = JSON.parse(mlBtn.getAttribute('data-ledger') || '[]');
            } catch (err) {
                ledger = [];
            }

            const ledgerMap = {};
            let paidCount = 0;
            let dueCount = 0;
            let dueTotal = 0;
            let skippedCount = 0;

            ledger.forEach((row) => {
                if (row.ym) ledgerMap[row.ym] = row;
                if (row.status === 'paid') paidCount += 1;
                if (row.status === 'due' || row.status === 'partial') {
                    dueCount += 1;
                    dueTotal += Number(row.due || 0);
                }
                if (row.status === 'skipped') skippedCount += 1;
            });

            const firstDue = ledger.find((r) => r.status === 'due' || r.status === 'partial');
            const defaultYm = firstDue?.ym || currentYm || (ledger[0]?.ym) || `${new Date().getFullYear()}-${String(new Date().getMonth() + 1).padStart(2, '0')}`;
            const defaultYear = parseInt(defaultYm.split('-')[0], 10) || new Date().getFullYear();

            mlState = {
                year: defaultYear,
                selectedYm: defaultYm,
                enrolledYm,
                currentYm,
                monthlyFee,
                ledgerMap,
                ledgerList: ledger,
            };

            if (mlCourseTitle) mlCourseTitle.textContent = courseTitle;
            if (mlStudentName) mlStudentName.textContent = studentName;
            if (mlMonthlyFee) mlMonthlyFee.textContent = `৳${monthlyFee.toLocaleString()}/mo`;
            if (mlPaymentForm) {
                mlPaymentForm.reset();
                mlPaymentForm.setAttribute('action', paymentUrl);
            }
            if (mlFormEnrollmentId) mlFormEnrollmentId.value = enrollmentId;
            if (mlSkipForm) mlSkipForm.setAttribute('action', skipUrl);

            if (mlSummaryPills) {
                mlSummaryPills.innerHTML = `
                    <span class="rounded-md bg-emerald-50 px-2.5 py-1 text-emerald-700 ring-1 ring-emerald-200/70">${paidCount} Paid</span>
                    <span class="rounded-md ${dueCount > 0 ? 'bg-rose-50 text-rose-700 ring-1 ring-rose-200/70' : 'bg-emerald-50 text-emerald-700'} px-2.5 py-1">${dueCount} Due (৳${dueTotal.toLocaleString()})</span>
                    <span class="rounded-md bg-slate-100 px-2.5 py-1 text-slate-600">${skippedCount} Off</span>
                `;
            }

            selectLedgerMonth(defaultYm);
            monthlyLedgerModal.classList.remove('hidden');
            monthlyLedgerModal.classList.add('flex');
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
            return;
        }

        const payBtn = e.target.closest('[data-open-quick-payment], [data-pay-enrollment]');
        if (payBtn && paymentModal && paymentForm) {
            const paymentUrl = payBtn.getAttribute('data-payment-url') || '#';
            const studentName = payBtn.getAttribute('data-student-name') || 'Student';
            const preselectedId = payBtn.getAttribute('data-selected-enrollment') || '';
            const suggestedAmount = payBtn.getAttribute('data-suggested-amount') || '';
            const suggestedMonth = payBtn.getAttribute('data-suggested-month') || '';
            let enrollments = [];
            try {
                enrollments = JSON.parse(payBtn.getAttribute('data-enrollments') || '[]');
            } catch (err) {
                enrollments = [];
            }

            paymentForm.reset();
            paymentForm.setAttribute('action', paymentUrl);
            if (paymentStudentName) {
                paymentStudentName.textContent = studentName;
            }

            if (paymentEnrollmentSelect) {
                paymentEnrollmentSelect.innerHTML = '<option value="">General Tuition / Account Payment</option>';
                enrollments.forEach((enr) => {
                    const option = document.createElement('option');
                    option.value = String(enr.id);
                    const due = Number(enr.due || 0);
                    const monthlyFee = Number(enr.monthly_fee || 0);
                    const isMonthly = enr.billing_type === 'monthly';
                    option.setAttribute('data-due', String(due));
                    option.setAttribute('data-monthly-fee', String(isMonthly ? monthlyFee : 0));

                    if (isMonthly) {
                        option.textContent = due > 0
                            ? `${enr.title} • Monthly ৳${monthlyFee.toLocaleString()}/mo (Due: ৳${due.toLocaleString()})`
                            : `${enr.title} • Monthly ৳${monthlyFee.toLocaleString()}/mo`;
                    } else {
                        option.textContent = due > 0
                            ? `${enr.title} (Due: ৳${due.toLocaleString()})`
                            : `${enr.title} (Settled)`;
                    }

                    if (preselectedId && String(enr.id) === String(preselectedId)) {
                        option.selected = true;
                    }
                    paymentEnrollmentSelect.appendChild(option);
                });
            }

            if (paymentAmountInput) {
                if (suggestedAmount) {
                    paymentAmountInput.value = suggestedAmount;
                } else if (enrollments.length > 0) {
                    const firstPriority = enrollments.find((item) => Number(item.due || 0) > 0)
                        || enrollments.find((item) => item.billing_type === 'monthly');
                    if (firstPriority && paymentEnrollmentSelect) {
                        paymentEnrollmentSelect.value = String(firstPriority.id);
                        const defaultAmt = Number(firstPriority.due || 0) > 0
                            ? firstPriority.due
                            : (firstPriority.monthly_fee || '');
                        if (defaultAmt) {
                            paymentAmountInput.value = String(defaultAmt);
                        }
                    }
                }
            }

            if (paymentMonthInput) {
                const targetMonth = suggestedMonth || paymentMonthInput.defaultValue || '';
                if (targetMonth) {
                    paymentMonthInput.value = targetMonth;
                    if (paymentMonthInput._flatpickr) {
                        setTimeout(() => {
                            paymentMonthInput._flatpickr.setDate(targetMonth, true);
                        }, 15);
                    }
                }
            }

            paymentModal.classList.remove('hidden');
            paymentModal.classList.add('flex');
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeStudentModals();
        }
    });

    // Student Create Form: Direct Course Selection Fee Counter & Filter
    const studentFormEnrollFee = document.getElementById('student-form-enroll-fee');
    const studentFormCourseSearch = document.getElementById('student-form-course-search');
    const studentFormCourseCheckboxes = document.querySelectorAll('[data-student-form-course-checkbox]');
    const studentFormCourseItems = document.querySelectorAll('[data-student-form-course-item]');

    if (studentFormCourseCheckboxes.length > 0 && studentFormEnrollFee) {
        const updateFormEnrollFee = () => {
            let total = 0;
            studentFormCourseCheckboxes.forEach((cb) => {
                if (cb.checked) {
                    total += parseInt(cb.getAttribute('data-price') || '0', 10) || 0;
                }
            });
            studentFormEnrollFee.textContent = `Selected Fee: ৳${total.toLocaleString()}`;
        };

        studentFormCourseCheckboxes.forEach((cb) => {
            cb.addEventListener('change', updateFormEnrollFee);
        });
        updateFormEnrollFee();
    }

    if (studentFormCourseSearch && studentFormCourseItems.length > 0) {
        studentFormCourseSearch.addEventListener('input', () => {
            const term = studentFormCourseSearch.value.trim().toLowerCase();
            studentFormCourseItems.forEach((item) => {
                const text = item.getAttribute('data-course-search') || '';
                item.classList.toggle('hidden', term !== '' && !text.includes(term));
            });
        });
    }

    // 14. Themed Flatpickr Calendar & Month Picker (Z Academy Purple Theme)
    const initThemedFlatpickr = () => {
        if (typeof flatpickr === 'undefined') return;

        document.querySelectorAll('[data-flatpickr="month"]').forEach((input) => {
            if (input._flatpickr) return;

            const plugins = [];
            if (typeof monthSelectPlugin !== 'undefined') {
                plugins.push(new monthSelectPlugin({
                    shorthand: false,
                    dateFormat: 'F Y',
                    altFormat: 'F Y',
                    theme: 'light',
                }));
            }

            flatpickr(input, {
                plugins,
                defaultDate: input.hasAttribute('data-allow-empty') ? (input.value || null) : (input.value || new Date()),
                disableMobile: true,
                allowInput: false,
            });
        });

        document.querySelectorAll('[data-flatpickr="date"]').forEach((input) => {
            if (input._flatpickr) return;

            flatpickr(input, {
                dateFormat: 'Y-m-d',
                altInput: true,
                altFormat: 'd M Y',
                altInputClass: 'admin-input h-11 w-full cursor-pointer rounded-xl border border-slate-200 bg-slate-50/50 pl-3.5 pr-10 text-sm text-slate-900 placeholder:text-slate-400',
                defaultDate: input.value || null,
                maxDate: 'today',
                disableMobile: true,
                allowInput: false,
            });
        });
    };

    initThemedFlatpickr();

    // Sync Flatpickr month pickers whenever modal forms reset
    [enrollForm, paymentForm].forEach((form) => {
        if (!form) return;
        form.addEventListener('reset', () => {
            setTimeout(() => {
                form.querySelectorAll('[data-flatpickr="month"]').forEach((input) => {
                    if (input._flatpickr) {
                        input._flatpickr.setDate(input.defaultValue || new Date(), true);
                    }
                });
            }, 0);
        });
    });
});
