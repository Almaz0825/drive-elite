"use strict";

if (document.querySelector('.banner')) {
    const img_container = document.querySelector('.banner_bgtext .content');
    let img_width = document.querySelectorAll('.banner_bgtext img');
    let banner_img = document.querySelectorAll('.banner_img img');
    let height = -489;
    let gap = 40;
    if (window.screen.width <= 390) {
        height = -211;
        gap = 30;
    }
    let index = 0;

    const anim_1 = [{
        opacity: "1",
        transform: "scale(1)",
    }, {
        opacity: "0",
        transform: "scale(0.3)"
    }];

    const anim_2 = [{
        opacity: "0",
        transform: "scale(0.3)"
    }, {
        opacity: "1",
        transform: "scale(1)"
    }];

    const config = {
        duration: 1500,
        easing: "ease-out",
        fill: "both"
    };

    var timer = setTimeout(Next_slide, 5000);

    document.querySelector('.banner_scroll .left').addEventListener('click', Prev_slide);
    document.querySelector('.banner_scroll .right').addEventListener('click', Next_slide);

    function Next_slide() {
        index++;
        if (index > 0) {
            document.querySelector('.banner_scroll .left').disabled = false;
        }
        if (index > 1) {
            document.querySelector('.banner_scroll .right').disabled = true;
        }
        document.querySelector(`.banner_radio input[id=r-${index + 1}]`).checked = true;
        height += img_width[img_width.length - 1 - index].height + gap;
        img_width[img_width.length - index].style.opacity = "0";
        img_container.style.transform = `translateY(${height}px)`;
        banner_img[index - 1].animate(anim_1, config);
        banner_img[index].style.visibility = "visible";
        banner_img[index].style.right = "0";
        clearTimeout(timer);
        if (index < 2) {
            timer = setTimeout(Next_slide, 5000);
        }
    }

    function Prev_slide() {
        index--;
        if (index < 1) {
            document.querySelector('.banner_scroll .left').disabled = true;
        }
        if (index < 2) {
            document.querySelector('.banner_scroll .right').disabled = false;
        }
        document.querySelector(`.banner_radio input[id=r-${index + 1}]`).checked = true;
        height -= img_width[img_width.length - 2 - index].height + gap;
        img_width[img_width.length - 1 - index].style.opacity = "1";
        img_container.style.transform = `translateY(${height}px)`;
        banner_img[index].animate(anim_2, config);
        banner_img[index + 1].style.visibility = "hidden";
        banner_img[index + 1].style.right = "-130%";
        clearTimeout(timer);
        timer = setTimeout(Next_slide, 5000);
    }

    const radio = document.querySelectorAll('.banner_radio input');
    radio.forEach((item, item_i) => {
        item.addEventListener('change', function () {
            while (index != item_i) {
                index < item_i ? Next_slide() : Prev_slide();
            }
        });
    });
}

const ele = document.getElementById('home-popular');
if (ele) {
    let pos = { left: 0, x: 0 };

    const mouseDownHandler = function (e) {
        ele.style.cursor = 'grabbing';
        ele.style.userSelect = 'none';

        pos = {
            left: ele.scrollLeft,
            x: e.clientX,
        };

        document.addEventListener('mousemove', mouseMoveHandler);
        document.addEventListener('mouseup', mouseUpHandler);
    };

    const mouseMoveHandler = function (e) {
        const dx = e.clientX - pos.x;
        ele.scrollLeft = pos.left - dx;
    };

    const mouseUpHandler = function () {
        ele.style.cursor = 'auto';
        ele.style.removeProperty('user-select');

        document.removeEventListener('mousemove', mouseMoveHandler);
        document.removeEventListener('mouseup', mouseUpHandler);
    };

    ele.addEventListener('mousedown', mouseDownHandler);
}

if (document.querySelector('.burger')) {
    document.querySelector('.burger').addEventListener('click', () => {
        document.querySelector('.burger_nav').classList.add('burger_active');
    });

    document.querySelector('.burger_nav svg').addEventListener('click', () => {
        document.querySelector('.burger_nav').classList.remove('burger_active');
    });
}

const dropdown = document.querySelector('.dropdown');
if (dropdown) {
    const drop_content = dropdown.querySelector('.drop_margin');
    dropdown.addEventListener('mouseenter', function () {
        drop_content.classList.add('active');
    });

    dropdown.addEventListener('mouseleave', function () {
        drop_content.classList.remove('active');
    });

    dropdown.addEventListener('touchstart', function (e) {
        e.preventDefault();
        drop_content.classList.toggle('active');
        document.addEventListener('click', dropdown_close);
    });

    function dropdown_close(e) {
        if (e.target.closest('dropdown')) return;
        drop_content.classList.remove('active');
        document.removeEventListener('click', dropdown_close);
    }
}

let input_file = document.getElementById('file_img_add');
if (input_file) {
    input_file.addEventListener('change', input_file_change);
}

let input_file_2 = document.getElementById('file_img_add_2');
if (input_file_2) {
    input_file_2.addEventListener('change', e => input_file_change(e, true));
}

function input_file_change(e, bool = false) {
    document.querySelector('input[type=submit]').disabled = false;
    const currFiles = e.target.files;
    let files_list = document.querySelector('.image_container .content');
    if (bool) {
        files_list.querySelectorAll('.img_item').forEach(item => {
            if (item.classList.contains('img_item_new')) {
                item.remove();
            }
        });
    } else {
        if (input_file_2) input_file_2.files = null;
        files_list.innerHTML = '';
    }
    const index = bool ? document.querySelectorAll('.image_container .img_item').length : 0;
    for (let i = 0; i < currFiles.length; i++) {
        let src = URL.createObjectURL(currFiles[i]);
        let div = document.createElement('li');
        div.setAttribute('data-id', i + index);
        div.classList.add('img_item');
        if (bool) div.classList.add('img_item_new');
        let img = document.createElement('img');
        img.setAttribute('src', src);
        div.append(img);
        div.innerHTML += '<svg data-imgid="' + (i + index) + '" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" onclick="removeFilesItem(this)">' +
            '<path d="M8.33333 8.33333L11.9999 11.9999M11.9999 11.9999L15.6665 15.6665M11.9999 11.9999L8.33333 15.6665M11.9999 11.9999L15.6665 8.33333M12 23C5.92487 23 1 18.0751 1 12C1 5.92487 5.92487 1 12 1C18.0751 1 23 5.92487 23 12C23 18.0751 18.0751 23 12 23Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />' +
            '</svg>';
        files_list.append(div);
    }
    if (!input_file_2) {
        $(".image_container .content").sortable({
            cursor: "grabbing"
        });
        $('.image_container .content').sortable({
            update: function (event) {
                let img_id = Array.from(event.target.querySelectorAll('li')).map(item => item.getAttribute('data-id')).filter(item => item != null);
                var dt = new DataTransfer();
                for (let i = 0; i < input_file.files.length; i++) {
                    dt.items.add(input_file.files[img_id[i]]);
                    // console.log(img_id[i]);
                }
                input_file.files = dt.files;
            }
        });
    }
}

if (document.location.href.includes('c=edit')) {
    $(".image_container .content").sortable({
        cursor: "grabbing"
    });
    $('.image_container .content').sortable({
        update: function (event) {
            let img_id = Array.from(event.target.querySelectorAll('li')).map(item => item.getAttribute('data-id')).filter(item => item != null);
            // console.log(img_id);
            document.querySelector('input[name=img_id]').value = img_id.join(',');
        }
    });
}

function removeFilesItem(element) {
    if (input_file_2) {
        const del = Array.from(document.querySelectorAll('.checkbox_delete input')).filter(item =>
            element.previousElementSibling.src.includes(item.value)
        );
        if (document.querySelectorAll('.image_container .content .img_item').length == 1) {
            document.querySelector('input[type=submit]').disabled = true;
        }
        del[0].checked = true;
    } else {
        var dt = new DataTransfer();
    }

    const index = element.closest('.img_item').dataset.id;
    element.parentElement.remove();

    let img_items = document.querySelectorAll('.image_container .content li');

    for (let i = 0; i < img_items.length; i++) {
        let data_id = img_items[i].getAttribute('data-id');
        if (data_id > index) {
            img_items[i].setAttribute('data-id', --data_id);
        }
    }


    if (input_file_2) {
        img_items = Array.from(img_items).map(item => item.getAttribute('data-id'));
        document.querySelector('input[name=img_id]').value = img_items.join(',');
        return;
    }

    for (let i = 0; i < input_file.files.length; i++) {
        if (i != index) {
            dt.items.add(input_file.files[i]);
        }
    }
    input_file.files = dt.files;
}

const car_img_slider = document.querySelector('.carpage .img_slider');

if (car_img_slider) {
    const prev_btn = car_img_slider.querySelector('.slider_btn.prev'),
        next_btn = car_img_slider.querySelector('.slider_btn.next'),
        img_container = car_img_slider.querySelector('.img_items'),
        img_items = img_container.querySelectorAll('img');

    const width = img_container.querySelector('img').width;
    const gap = Number(getComputedStyle(img_container).gap.replace("px", ""));

    prev_btn.addEventListener('click', Prev_slide);
    next_btn.addEventListener('click', Next_slide);

    let translateY = 0,
        index = 0,
        visibleCountIndex = 3;

    if (img_items.length <= 4) {
        next_btn.disabled = true;
    }

    function Next_slide() {
        index++;

        if (prev_btn.disabled) {
            prev_btn.disabled = false;
        }
        if (index + visibleCountIndex == img_items.length - 1) {
            next_btn.disabled = true;
        }

        for (let i = 0; i < img_items.length; i++) {
            if (i >= index && i <= index + visibleCountIndex) {
                img_items[i].style.opacity = "1";
            } else {
                img_items[i].style.opacity = "0";
            }
        }

        translateY -= width + gap;
        img_container.style.transform = `translateX(${translateY}px)`;
    }

    function Prev_slide() {
        index--;

        if (index < 1) {
            prev_btn.disabled = true;
        }
        if (next_btn.disabled) {
            next_btn.disabled = false;
        }

        for (let i = 0; i < img_items.length; i++) {
            if (i >= index && i <= index + visibleCountIndex) {
                img_items[i].style.opacity = "1";
            } else {
                img_items[i].style.opacity = "0";
            }
        }

        translateY += width + gap;
        img_container.style.transform = `translateX(${translateY}px)`;
    }
}

let cat_list = Array.from(document.querySelectorAll(".list .name"));
cat_list = cat_list.map(item => item.textContent.toLowerCase());
function Modal_form(id) {
    const modal = document.getElementById(id);
    const input = modal.querySelector('input[name="cat"]');
    const btn = modal.querySelector('input[type="submit"]');
    const text = modal.querySelector('.error');
    let first_value = "";
    if (id == "modal-edit") {
        first_value = input.value.toLowerCase();
    }

    input.addEventListener('input', function () {
        if (cat_list.includes(input.value.toLowerCase()) && input.value.toLowerCase() != first_value) {
            btn.disabled = true;
            text.style.display = 'block';
        } else {
            btn.disabled = false;
            text.style.display = 'none';
        }
    });
}

function Modal_open(id, type = 0, cat_id = 0, btn = null) {
    const modal_container = document.getElementById(id);
    modal_container.classList.add('active');
    if ($(document).height() > $(window).height()) {
        var scrollTop = ($('html').scrollTop()) ? $('html').scrollTop() : $('body').scrollTop();
        $('html').addClass('noscroll').css('top', -scrollTop);
    }

    modal_container.addEventListener('click', modal_close);
    document.addEventListener('keydown', modal_close_btn);

    if (type) {
        if (type == 1) {
            modal_container.querySelector('input[name="cat"]').value = btn.closest('.list_item').querySelector('.name').textContent;
        } else if (type == 2) {
            modal_container.querySelector('.cat_del_name').textContent = btn.closest('.list_item').querySelector('.name').textContent;
        }
        modal_container.querySelector('input[name="cat_id"]').value = cat_id;
    }
}

function modal_close(e) {
    const close_btn = this.querySelector('.close_btn');
    if (e.target == this || e.target == close_btn) {
        this.classList.remove('active');
        var scrollTop = parseInt($('html').css('top'));
        $('html').removeClass('noscroll');
        $('html,body').scrollTop(-scrollTop);

        if (e.target.id == "modal-edit" || e.target.id == "modal-add") {
            this.querySelector('.error').style.display = "none";
            this.querySelector('input[name="cat"]').value = "";
        }
        if (e.target.id == "modal-del") {
            document.getElementById('cat_count').closest('.error').style.display = 'none';
            document.querySelector('#modal-del input[type=submit]').disabled = false;
        }
    }
}

function modal_close_btn(e) {
    if (e.code == 'Escape') {
        const modal_container = document.querySelector('.modal_container.active');
        modal_container.classList.remove('active');
        var scrollTop = parseInt($('html').css('top'));
        $('html').removeClass('noscroll');
        $('html,body').scrollTop(-scrollTop);

        if (modal_container.id == "modal-edit" || e.target.id == "modal-add") {
            modal_container.querySelector('.error').style.display = "none";
            modal_container.querySelector('input[name="cat"]').value = "";
        }
    }
}

function category_delete(count) {
    document.getElementById('cat_count').closest('.error').style.display = 'block';
    document.getElementById('cat_count').textContent = count;
    document.querySelector('#modal-del input[type=submit]').disabled = true;
}

const faq = document.querySelector('.question_content');

if (faq) {
    faq.addEventListener('click', function (e) {
        let targetItem = e.target.closest('.item_title');
        if (!targetItem) return;

        let currentText = targetItem.nextElementSibling;
        let faq_items = faq.querySelectorAll('.question_item');
        for (let i = 0; i < faq_items.length; i++) {
            const item = faq_items[i].querySelector('.item_title');
            if (item != targetItem) {
                item.classList.remove('active');
                item.nextElementSibling.style.maxHeight = 0;
            }
        }

        targetItem.classList.toggle('active');
        if (targetItem.classList.contains('active')) {
            currentText.style.maxHeight = currentText.scrollHeight + 'px';
        } else {
            currentText.style.maxHeight = 0;
        }
    });
}

function Select_open(select) {
    const container = select.closest('.select_container');
    container.classList.toggle('open');
    select.addEventListener('blur', select_close);

    document.addEventListener('wheel', select_close);
}

function select_close() {
    document.querySelector('.select_container').classList.remove('open');
    document.removeEventListener('wheel', select_close);
}

function Filter_open(id, btn) {
    const modal_container = document.getElementById(id);
    document.body.style.overflow = "hidden";
    modal_container.style.right = "0";
    btn.style.opacity = "0";
    const fon = document.querySelector('.filter_fon');
    fon.style.display = "block";
    fon.style.opacity = "1";

    fon.addEventListener('click', function (e) {
        if (e.target == fon) {
            modal_container.style.right = "-100%";
            document.body.style.overflow = "";
            btn.style.opacity = "1";
            fon.style.opacity = "0";
            fon.style.display = "none";
        }
    });
}

function specs_all_btn(button) {
    const specs_list = button.previousElementSibling;
    const search = specs_list.querySelector('.search-input');
    if (search) {
        search.classList.toggle("active");
        specs_list.classList.toggle("overflow-2");
        search.addEventListener('input', search_input);
    } else {
        specs_list.classList.toggle("overflow");
    }
    button.querySelector('svg').classList.toggle("all_btn_img");
    let btn_text = button.querySelector('.all_btn_p');
    if (btn_text.textContent == "Показать все") {
        btn_text.textContent = "Скрыть";
    } else {
        if (search) {
            search.value = "";
            document.querySelectorAll('#search_list .checkbox_item').forEach(element => {
                element.style.display = "block";
            });
        }
        specs_list.scrollTo({ top: 0 });
        btn_text.textContent = "Показать все";
    }
}

function search_input() {
    let i = 0;
    let items = document.querySelectorAll('#search_list .checkbox_item');
    items.forEach(element => {
        if (element.textContent.toLowerCase().includes(this.value.toLowerCase())) {
            element.style.display = "block";
            i++;
        } else {
            element.style.display = "none";
        }
    });
    if (i == 0) {
        document.querySelector('.search_empty').style.display = "block";
    } else {
        document.querySelector('.search_empty').style.display = "none";
    }
}

function fav_btn(svg, product_id, page_specs = false) {
    let bool = 1;
    if (!svg.classList.contains('active')) {
        bool = 2;
    }
    $.post('pages/fav_add.php',
        {
            'fav': bool,
            'product_id': product_id
        }, () => {
            svg.classList.toggle('active');
            if (page_specs) {
                let text = svg.querySelector('.text');
                if (text.textContent == "В избранное") {
                    text.textContent = "В избранном";
                } else {
                    text.textContent = "В избранное";
                }
            }
        }
    );
}

function admin_search_list(container_name, page_name, input, dop_param = 0) {
    $('.' + container_name).load('administrator/searchpage.php',
        {
            'search': input.value,
            'page_name': page_name,
            'dop_param': dop_param
        }
    );

    let search = input.value ? "&search=" + input.value : "";
    if (dop_param) {
        search += "&status=" + dop_param;
        document.querySelectorAll('.filter_sort a').forEach(item => {
            item.href = item.href.split('&search').shift();
            if (input.value) item.href += "&search=" + input.value;
        });
    }
    history.pushState(null, null, "?p=" + page_name + search);
}

const form = document.querySelector('#filter_modal');
if (form) {
    form.addEventListener('input', catalog_filter);
    form.addEventListener('submit', (e) => { e.preventDefault() });
    document.querySelector('#sort').addEventListener('input', catalog_filter);
    document.querySelector('.search-input input[name=search]').addEventListener('input', catalog_filter);
    document.querySelector('.btn-reset').addEventListener('click', catalog_filter);
}

function Model_change(input, brend_id) {
    let model_list = document.getElementById('model_list');
    if (input.value == 0) {
        model_list.classList.add('disabled');
        model_list.open = false;
        model_list.querySelector('.model_list').innerHTML = '';
        document.getElementById('road_noactive').className = "nav-active";
        document.querySelector('.road_stroke.brend_active').style.display = 'none';
    } else {
        model_list.classList.remove('disabled');
        const text = input.nextElementSibling.textContent.trim();
        document.querySelector('.road_stroke.brend_active').style.display = 'flex';
        document.getElementById('road_noactive').className = "nav-gray";
        document.getElementById('road_brend').textContent = text;

        $('.model_list').load('pages/catalog_model_list.php', { 'id': brend_id });
        model_list.open = true;
    }
}

function catalog_filter(e) {
    if (e.target.name == "search_modal") return;
    let filter = {};
    if (e.target.classList.contains("btn-reset")) {
        form.reset();
    } else {
        const data = new FormData(form);
        filter = {
            c2: [],
            c3: []
        };
        for (let [key, value] of data) {
            if (key == 'c2' || key == 'c3') {
                if (key == 'c2' && filter['c'] != new URLSearchParams(document.location.search).get('c')) {
                    continue;
                }
                filter[key].push(value);
            } else if (value) {
                if (key.includes('max') || key.includes('min')) {
                    value = value.replace(/\s/g, '');
                }
                filter[key] = value;
            }
        }
    }
    $('.cars_list').load('pages/catalog_filter.php',
        {
            'filter': filter
        }, () => {
            let search = "";
            for (const key in filter) {
                if (filter[key].length > 0 && key != 'user_id') {
                    if (key == 'c' && !filter[key][0]) {
                        continue;
                    }
                    search += "&" + key + "=" + filter[key];
                }
            }
            history.pushState(null, null, "?page=catalog" + search);

            if (e.target.classList.contains("btn-reset")) {
                document.location.reload();
            }
        }
    );
}

const input_tel = document.querySelectorAll('input[type=tel]');
if (input_tel) {
    input_tel.forEach(item => {
        item.addEventListener('keypress', function (e) {
            let length = this.value.length;
            if (!Number(e.key) && e.key != 0 || e.code == "Space") {
                e.preventDefault();
            } else if ((e.key == 8 || e.key == 7) && length == 0) {
                e.preventDefault();
                this.value = "+7";
            } else {
                let num = this.value.replace('+7', '').replace(/\D/g, '').split(/(?=.)/);
                let i = num.length;
                if (0 <= i) num.unshift('+7');
                if (1 <= i) num.splice(1, 0, ' (');
                if (3 <= i) num.splice(5, 0, ') ');
                if (6 <= i) num.splice(9, 0, '-');
                if (8 <= i) num.splice(12, 0, '-');
                this.value = num.join('');
            }
        });
    });
}

// document.getElementById('phone_input').addEventListener('input', function (e) {
//     let x = e.target.value.replace(/\D/g, '').match(/(\d{0,1})(\d{0,3})(\d{0,3})(\d{0,2})(\d{0,2})/);

//     let formatted = '+7';

//     if (x[2]) formatted += '(' + x[2];
//     if (x[2].length === 3) formatted += ')';
//     if (x[3]) formatted += '-' + x[3];
//     if (x[4]) formatted += '-' + x[4];
//     if (x[5]) formatted += '-' + x[5];

//     e.target.value = formatted;
// });

const input_numbers = document.querySelectorAll('.input-number');
if (input_numbers) {
    input_numbers.forEach(item => {
        item.addEventListener('keypress', function (e) {
            if (!Number(e.key) && e.key != 0 || e.code == "Space") {
                e.preventDefault();
            }
            if (e.key == 0 && e.target.selectionStart == 0) {
                e.preventDefault();
            }
        });
        item.addEventListener('input', function (e) {
            formatNumberWithSpaces(e.target);
        });
        if (item.value) {
            formatNumberWithSpaces(item);
        }
    });
}

function formatNumberWithSpaces(input) {
    const selectionStart = input.selectionStart;

    const selectionEnd = input.selectionEnd;
    const oldValue = input.value;

    const noSpacesValue = oldValue.replace(/\s/g, '');

    let cursorPosition = selectionStart;

    const spacesBeforeCursor = oldValue.substring(0, selectionStart).match(/\s/g);
    const spacesCountBefore = spacesBeforeCursor ? spacesBeforeCursor.length : 0;

    cursorPosition -= spacesCountBefore;

    let formattedValue = noSpacesValue.replace(/\B(?=(\d{3})+(?!\d))/g, ' ');

    let newCursorPosition = cursorPosition;

    if (cursorPosition > 0) {
        const beforeCursor = formattedValue.substring(0, cursorPosition);
        const spaceMatches = beforeCursor.match(/\s/g);
        newCursorPosition += spaceMatches ? spaceMatches.length : 0;
    }

    input.value = formattedValue;

    if (selectionStart !== oldValue.length) {
        input.setSelectionRange(newCursorPosition, newCursorPosition + (selectionEnd - selectionStart));
    }
}

function home_search_model(select, id, bool = 0) {
    if (select.value) {
        $('#' + id).load('pages/catalog_model_list.php', { 'id': select.value, 'home_page': true, 'bool': bool });
    } else {
        if (bool) {
            document.getElementById(id).innerHTML = '<option value="">Модель</option>';
        } else {
            document.getElementById(id).innerHTML = '<option value="">Все модели</option>';
        }
    }
}

function home_search() {
    let brend = document.querySelector('.search select[name=brend]').value;
    let model = document.querySelector('.search select[name=model]').value;
    let body = document.querySelector('.search select[name=body]').value;

    let url = "?page=catalog";
    if (brend) url += "&c=" + brend;
    if (model) url += "&c2=" + model;
    if (body) url += "&c3=" + body;
    document.location.href = url;
}

function home_popular(input) {
    $('#home-popular').load('pages/home_popular.php', { 'id': input.value });
}

function date_change(input) {
    let date = input.value.split('T');
    if (date[1] > '20:00' || date[1] < '08:00') {
        input.nextElementSibling.style.display = 'block';
    } else {
        input.nextElementSibling.style.display = 'none';
    }
    let minute = Math.floor(date[1].split(':').pop() / 15) * 15;
    if (minute == 0) minute = '00';
    date[1] = date[1].substring(0, date[1].length - 2) + minute;
    input.value = date.join('T');
}

const fadeElements = document.querySelectorAll('.fade-in');

if (fadeElements) {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.05
    });

    fadeElements.forEach(el => observer.observe(el));
}