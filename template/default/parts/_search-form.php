<?php
# @Author: Waris Agung Widodo <user>
# @Date:   2018-01-25T10:31:54+07:00
# @Email:  ido.alit@gmail.com
# @Filename: _search-form.php
# @Last modified by:   user
# @Last modified time: 2018-01-26T16:53:56+07:00

if ($opac->invalid_token) {
    //die($opac->error('invalid CSRF token'));
}
?>

<div class="search" id="search-wraper" xmlns:v-bind="http://www.w3.org/1999/xhtml">
    <div class="search-shell search-shell-modern shadow-xl">
        <div class="smart-search-head">
            <div>
                <p class="text-search-label mb-1 text-uppercase letter-space-1">
                    <?= __('Smart Search'); ?>
                </p>
                <small class="text-search-sub"><?= __('Cari koleksi dengan cepat sesuai kebutuhan Anda.'); ?></small>
            </div>
            <span class="badge badge-soft-primary d-none d-md-inline-flex align-items-center">
                <i class="fas fa-magic mr-2"></i><?= __('Auto-suggest'); ?>
            </span>
        </div>

        <form class="search-form-modern" action="index.php" method="get" @submit.prevent="searchSubmit">
            <input type="hidden" name="search" value="search">
            <div class="search-input-wrapper d-flex align-items-center">
                <div class="search-icon-pill">
                    <i class="fas fa-search"></i>
                </div>
                <input ref="keywords" v-model.trim="keywords"
                       @focus="searchOnFocus" @blur="searchOnBlur" type="text" id="search-input"
                       :name="searchBy" class="input-transparent flex-grow-1 text-dark"
                       autocomplete="off"
                       placeholder="<?= __('Enter keyword to search collection...');?>"/>
                <button type="submit" class="btn btn-primary btn-pill ml-3 px-4 d-flex align-items-center">
                    <span class="mr-2"><?= __('Search'); ?></span>
                    <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </form>

        <div class="d-flex flex-nowrap align-items-center mt-3 search-chip-row">
            <span class="text-search-sub mr-3 mb-2 d-flex align-items-center">
                <i class="far fa-compass"></i>
            </span>
            <a :class="[searchBy === 'keywords' ? 'chip chip-active' : 'chip', 'mr-2', 'mb-2']"
               @click.prevent="searchOnClick('keywords')" style="cursor: pointer;"><?= __('ALL')?></a>
            <a :class="[searchBy === 'author' ? 'chip chip-active' : 'chip', 'mr-2', 'mb-2']"
               @click.prevent="searchOnClick('author')" style="cursor: pointer;"><?= __('Author');?></a>
            <a :class="[searchBy === 'subject' ? 'chip chip-active' : 'chip', 'mr-2', 'mb-2']"
               @click.prevent="searchOnClick('subject')" style="cursor: pointer;"><?= __('Subject');?></a>
            <a :class="[searchBy === 'isbn' ? 'chip chip-active' : 'chip', 'mr-2', 'mb-2']"
               @click.prevent="searchOnClick('isbn')" style="cursor: pointer;"><?= __('ISBN/ISSN');?></a>
            <a class="chip chip-outline mr-2 mb-2" data-toggle="modal" data-target="#adv-modal">
                <i class="fas fa-sliders-h mr-2"></i><?= __('Advanced Search');?></a>
            <span class="badge badge-soft-primary d-inline-flex align-items-center ml-auto d-md-none">
                <i class="fas fa-magic mr-2"></i><?= __('Auto-suggest'); ?>
            </span>
        </div>

        <transition name="slide-fade">
            <div v-if="show" class="advanced-wraper shadow-sm mt-3" id="advanced-wraper"
                 v-click-outside="hideSearch">
                <div class="advanced-header d-flex align-items-center justify-content-between mb-2">
                    <div class="d-flex align-items-center">
                        <span class="pill-muted mr-2"><i class="fas fa-sliders-h"></i></span>
                        <div>
                            <p class="m-0 font-weight-semibold text-dark"><?= __('Pencarian Spesifik'); ?></p>
                            <small class="text-muted"><?= __('Sesuaikan filter untuk hasil lebih presisi.'); ?></small>
                        </div>
                    </div>
                    <i @click="hideSearch"
                       class="far fa-times-circle text-danger cursor-pointer"></i>
                </div>
                <div v-if="lastKeywords.length === 0" class="text-muted small px-1 py-2">
                    <?= __('Belum ada riwayat. Mulai ketik untuk menyimpan pencarian Anda.'); ?>
                </div>
                <div v-else class="list-group list-group-flush list-recent">
                    <a :href="`index.php?${tmpObj[k].searchBy}=${tmpObj[k].text}&search=search`"
                       class="list-group-item list-group-item-action d-flex align-items-center justify-content-between"
                       v-for="k in lastKeywords" :key="k">
                        <span class="d-flex align-items-center">
                            <i class="far fa-clock text-grey-dark mr-2"></i>
                            <span class="italic">{{tmpObj[k].text}}</span>
                        </span>
                        <span class="badge badge-soft-primary text-uppercase">{{ tmpObj[k].searchBy }}</span>
                    </a>
                </div>
                <div class="mt-3">
                    <a class="btn btn-outline-primary btn-sm" data-toggle="modal" data-target="#adv-modal">
                        <i class="fas fa-sliders-h mr-2"></i><?= __('Buka Advanced Search'); ?>
                    </a>
                </div>
            </div>
        </transition>
    </div>
</div>
