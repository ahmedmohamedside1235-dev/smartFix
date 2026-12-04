import { controllers } from 'chart.js';
import $ from 'jquery';
import Swal from 'sweetalert2';
import { Offcanvas } from 'bootstrap';

let functionsShowData = {
    'admins': showAdmins,
    'clients': showClients,
    'fixers': showFixers,
    'orders': showOrders
};

let paginationState = {
    admins: { isLoading: false, currentPage: 1 },
    clients: { isLoading: false, currentPage: 1 },
    fixers: {
        'all': { isLoading: false, currentPage: 1 },
        'pending': { isLoading: false, currentPage: 1 },
        'approved': { isLoading: false, currentPage: 1 },
        'banned': { isLoading: false, currentPage: 1 }
    },
    orders: {
        'all': { isLoading: false, currentPage: 1 },
        'pending': { isLoading: false, currentPage: 1 },
        'reviewing': { isLoading: false, currentPage: 1 },
        'priced': { isLoading: false, currentPage: 1 },
        'accepted': { isLoading: false, currentPage: 1 },
        'refused': { isLoading: false, currentPage: 1 },
        'finished': { isLoading: false, currentPage: 1 }
    },
};

let timeOut = null;
let formEditInfo = document.querySelector("#FormEditInfo");
let formEditPassword = document.querySelector("#FormEditPassword");
let functionModelOffcanvas = {
    'client': insertClient,
    'fixer': insertFixer,
    'admin': insertAdmin,
    'order': insertOrder,
}

let dataModel = {
    'admin': [],
    'client': [],
    'fixer': [],
    'order': [],
}

window.getPaginationData = function (pageNumber, typeData, element, status = null) {
    let data = {
        page: pageNumber,
        type: typeData
    }

    let state = paginationState[typeData];

    if (status) {
        data['status'] = status;
        state = paginationState[typeData][status];
    }

    if (state.isLoading || Number(pageNumber) === state.currentPage) return;

    state.isLoading = true;
    let $paginate = $(element).closest('.paginate');
    $paginate.find('.pagination').addClass('loading');

    $.ajax({
        url: '/admin/getPaginationData',
        type: "post",
        data: data,
        success: (response) => {
            let data = response[typeData];
            state.currentPage = response.current_page;
            functionsShowData[typeData](data, typeData, status);
            showPagination($paginate, response.current_page, response.total, response.last_page, typeData, response.from_to, status);
        },

        error: (error) => {
            showMessage('error', "Error fetching data. Please try again.");
        },

        complete: () => {
            state.isLoading = false;
            $paginate.find('.pagination').removeClass('loading');
        }
    });
}

function showPagination($paginate, current_page, total, last_page, type, count, status) {

    let isMobile = window.innerWidth <= 567,
        edge = isMobile ? 1 : 2,

        $paginateEle = $paginate.find('.pagination'),
        prevPage = (current_page - 1) < 1 ? 1 : (current_page - 1),
        nextPage = (current_page + 1) > last_page ? last_page : (current_page + 1),
        statusOfFixer = status ? `'${status}'` : null;

    $paginateEle.html('');

    // Prev
    $paginateEle.append(`
        <li class="page-item me-1" onclick="getPaginationData('${prevPage}' , '${type}' , this , ${statusOfFixer})">
            <a class="page-link ${current_page == 1 ? 'disabled hide' : ''}">
                <i class="fa-solid fa-angles-left"></i>
            </a>
        </li>
    `);

    // Pages
    let dotsAdded = false;

    for (let i = 1; i <= last_page; i++) {

        let isFirst = i <= edge;
        let isLast = i > last_page - edge;
        let isCurrent = i == current_page;

        if (isFirst || isLast || isCurrent) {
            dotsAdded = false;

            $paginateEle.append(`
                <li class="page-item me-1" onclick="getPaginationData('${i}' , '${type}' , this, ${statusOfFixer})">
                    <a class="page-link ${current_page == i ? 'active' : ''}">${i}</a>
                </li>
            `);

        } else if (!dotsAdded) {
            dotsAdded = true;

            $paginateEle.append(`
                <li class="page-item me-1">
                    <a class="page-link disabled" style="pointer-events:none">...</a>
                </li>
            `);
        }
    }

    // Next
    $paginateEle.append(`
        <li class="page-item me-1" onclick="getPaginationData('${nextPage}' , '${type}' , this, ${statusOfFixer})">
            <a class="page-link ${current_page == last_page ? 'disabled hide' : ''}">
                <i class="fa-solid fa-angles-right"></i>
            </a>
        </li>
    `);

    $paginate.find('.paginate-info p').html(`${count} of ${total} ${type}`);
}

function showAdmins(admins, typeData) {
    $(`table tbody[data-type=${typeData}]`).html('');
    for (let admin of admins) {
        let formattedDate = new Date(admin.created_at)
            .toISOString()
            .slice(0, 10),
            authCreatedAt = new Date(authUser.created_at),
            adminCreatedAt = new Date(admin.created_at),
            content = '',
            avatar = '';

        if (authCreatedAt > adminCreatedAt) {
            content = `<span class="stamp priced">
                                    <i class="fa-solid fa-lock"></i>Senior
                                </span>`;
        } else {
            content = `<span class="text-2">Junior</span>`;
        }

        if (admin.photo_path) {
            avatar = `<img src="${admin.photo_path}" class="img-fluid avatar me-2" alt="">`;
        } else {
            avatar =
                `<span class="avatar d-flex justify-content-center align-items-center me-2">
                            ${admin['name'].slice(0, 1).toUpperCase()}
                        </span>
                        `
        }


        $(`table tbody[data-type=${typeData}]`).append(`
            <tr data-bs-toggle="offcanvas" onclick='insertDataOffcanvas("${admin.id}", "admin")'
                href="#detailPanelAdmin" data-id="${admin.id}">
                <td class="d-flex gap-2 align-items-center text-start">
                    ${avatar}
                    <div class="info">
                        <p class="mb-0">${admin['name']}</p>
                        <div class="text-2 small">
                            ${admin['email']}
                        </div>
                    </div>
                </td>

                <td>${admin['gender']}</td>

                <td class="mono">${formattedDate}</td>

                <td>
                    ${content}
                </td>

                <td>
                    <span class="status me-1 position-relative ${admin['online'] ? 'on' : ''}"></span>
                    <span class="stamp ${admin['is_banned'] ? 'refused' : 'finished'}" data-status>
                        <i class="fa-solid ${admin['is_banned'] ? 'fa-user-slash' : 'fa-user-check'}"></i>
                        ${admin['is_banned'] ? 'Banned' : 'Active'}
                    </span>
                </td >
            </tr>

        `)
    }
}

function showClients(clients, typeData) {
    $(`table tbody[data-type=${typeData}]`).html('');
    for (let client of clients) {
        let avatar = '';

        if (client.photo_path) {
            avatar = `<img src="${client.photo_path}" class="img-fluid avatar me-2" alt="">`;
        } else {
            avatar =
                `<span class="avatar d-flex justify-content-center align-items-center me-2">
                    ${client['name'].slice(0, 1).toUpperCase()}
                </span>
                `
        }

        $(`table tbody[data-type=${typeData}]`).append(`
            <tr data-bs-toggle="offcanvas" onclick='insertDataOffcanvas("${client.id}" , "client")' href="#detailPanelClient" data-id="${client.id}">
                <td class="d-flex gap-2 align-items-center text-start">
                    ${avatar}
                    <div class="info">
                        <p class="mb-0">${client['name']}</p>
                        <div class="text-2 small">
                            ${client['email']}
                        </div>
                    </div>
                </td>

                <td>${client['phone']}</td>

                <td title="${client['address']}">${client['address'].slice(0, 20)}...</td>

                <td>${client['orders_count']}</td>

                <td><i class="fa-solid fa-person-cane eyebrow"></i> ${client['age']}</td>

                <td>
                    <span class="status me-1 position-relative ${client['online'] ? 'on' : ''}"></span>
                   <span class="stamp ${client['is_banned'] ? 'refused' : 'finished'}" data-status>
                        <i class="fa-solid ${client['is_banned'] ? 'fa-user-slash' : 'fa-user-check'}"></i>
                        ${client['is_banned'] ? 'Banned' : 'Active'}
                    </span>
                </td >
            </tr>
        `)
    }
}

function showFixers(fixers, typeData, statusFixer) {
    $(`table tbody[data-type=${typeData}][data-status=${statusFixer}]`).html('');
    for (let fixer of fixers) {
        let avatar = '';

        if (fixer.photo_path) {
            avatar = `<img src="${fixer.photo_path}" class="img-fluid avatar me-2" alt="">`;
        } else {
            avatar =
                `<span class="avatar d-flex justify-content-center align-items-center me-2">
                    ${fixer['name'].slice(0, 1).toUpperCase()}
                </span>
                `
        }


        $(`table tbody[data-type=${typeData}][data-status=${statusFixer}]`).append(`
            <tr data-bs-toggle="offcanvas" onclick="insertDataOffcanvas( '${fixer.id}', 'fixer')" href="#detailPanelFixer" data-id="${fixer.id}">
                <td class="d-flex gap-2 align-items-center text-start">
                    ${avatar}
                    <div class="info">
                        <p class="mb-0">${fixer['name']}</p>
                        <div class="text-2 small">
                            ${fixer['email']}
                        </div>
                    </div>
                </td>

                <td>${fixer['specialty']}</td>

                <td>${fixer['city']}</td>

                <td>${getRate(fixer['rate'])}</td>

                <td>${fixer['reviewing_cost']}</td>

                <td>
                    <span class="status me-1 position-relative ${fixer['online'] ? 'on' : ''}"></span>
                   <span class="stamp ${fixer['is_banned'] ? 'refused' : 'finished'}" data-status>
                        <i class="fa-solid ${fixer['is_banned'] ? 'fa-user-slash' : 'fa-user-check'}"></i>
                        ${fixer['is_banned'] ? 'Banned' : 'Active'}
                    </span>
                </td>

                <td>
                   <span class="stamp ${!fixer['approved'] ? 'priced' : 'finished'}" data-status-approve>
                        <i class="fa-solid ${!fixer['approved'] ? 'fa-hourglass-half' : 'fa-person-circle-check'}"></i>
                        ${!fixer['approved'] ? 'Pending' : 'Approved'}
                    </span>
                </td>
            </tr>
        `)
    }
}

function showOrders(orders, typeData, statusOrder) {
    $(`table tbody[data-type=${typeData}][data-status=${statusOrder}]`).html('');
    let status = {
        'pending': 'fa-hourglass-half',
        'reviewing': 'fa-magnifying-glass',
        'priced': 'fa-tag',
        'accepted': 'fa-handshake',
        'refused': 'fa-ban',
        'finished': 'fa-circle-check',
    };

    for (let order of orders) {

        let formattedNumber = '---';
        if (order['total_cost'] != null) {
            formattedNumber = new Intl.NumberFormat('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(order['total_cost']);
        }

        let formattedDate = new Date(order.created_at)
            .toISOString()
            .slice(0, 10);

        $(`table tbody[data-type=${typeData}][data-status=${statusOrder}]`).append(`
            <tr data-bs-toggle="offcanvas" onclick="insertDataOffcanvas( '${order.id}', 'order')" href="#detailPanelOrder">
                <td class="d-flex gap-2 align-items-center eyebrow"> #${order['id'].toUpperCase().slice(-8)} </td>

                <td>${order['client']['name']}</td>

                <td> ${order['fixer']['name']}</td>

                <td>
                    <span class="stamp ${order['status']}">
                        <i class="fa-solid ${status[order['status']]}"></i>
                        ${ucfirst(order['status'])}
                    </span>
                </td>

                <td> ${order['scheduled_at'] ?? '---'}</td>

                <td>
                    ${formattedNumber}
                </td>

                <td>
                    ${getRate(order['rate'])}
                </td>
                
                <td>${formattedDate}</td>
            </tr>
        `)
    }
}

function getRate(rate) {
    if (!rate) return '<p class="text-2 mb-0">Not Rated</p>'

    let stars = ''

    for (let i = 0; i < rate; i++) {
        stars += `<span class="eyebrow"><i class="fa-solid fa-star icon"></i></span>`;
    }

    for (let i = 0; i < 5 - rate; i++) {
        stars += `<span class="eyebrow"><i class="fa-regular fa-star icon"></i></span>`;
    }

    return stars;
}


function ucfirst(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}

function checkValuesObject(dataForm) {
    $(`form p`).addClass('d-none').text('');
    $(`form input , form select`).removeClass('invalid')

    for (let key in dataForm) {
        if (key === '_token') {
            continue;
        }

        if (key === 'photo') {
            if (dataForm['photo'].size != 0) {
                return false;
            }

            continue;
        }

        if (authUser[key] != dataForm[key]) {
            return false;
        }
    }

    return true;
}

function checkUpdateImage(admin) {
    if (admin.photo != authUser.photo) {
        $('.panel-image .avatar').remove();

        $('.panel-image').prepend(`
            <img src="storage/${admin.photo}" class="avatar img-fluid">
        `);

        $('#FormEditInfo input[name="photo"]').val('');
    }
}

function showErrorInputs(formName, errors) {
    for (let errorKey in errors) {
        $(`#${formName} p.${errorKey}Error`).removeClass('d-none').text(errors[errorKey][0]);
        $(`#${formName} input[name="${errorKey}"] , #${formName} select[name="${errorKey}"]`).addClass('invalid');
    }
}

function showMessage(status, msg) {
    $(".message.system p").removeClass('success error').addClass(status).text(msg);
    $(".message.system").addClass('show');

    clearTimeout(timeOut);

    timeOut = setTimeout(() => {
        $(".message.system").removeClass('show');
    }, 3000);
}

window.showPassword = function (btn, status) {

    if (status == 'show') {
        $(btn).find('i').removeClass('fa-eye').addClass('fa-eye-slash');
        $(btn).attr('onclick', "showPassword(this, 'hide')");
        $(btn).parent().find('input').attr('type', 'text');
        return;
    }

    $(btn).find('i').removeClass('fa-eye-slash').addClass('fa-eye');
    $(btn).parent().find('input').attr('type', 'password');
    $(btn).attr('onclick', "showPassword(this, 'show')");
}

formEditInfo.addEventListener('submit', function (e) {
    e.preventDefault();

    let data = new FormData(this),
        newValues = Object.fromEntries(data.entries());

    if (checkValuesObject(newValues)) {
        showMessage('success', "No Change , the same information");
        return;
    }

    $(this).addClass('loading');

    $.ajax({
        url: '/admin/editInfo',
        type: "post",
        data: data,
        success: (response) => {
            checkUpdateImage(response.admin);
            authUser = response.admin;
            $(this).removeClass('loading');
            $('h2.nameInfo').text(response.admin.name)
            $('.email.emailInfo').text(response.admin.email)
            showMessage('success', response.message);
        },

        error: (response) => {
            $(this).removeClass('loading');
            showErrorInputs('FormEditInfo', response.responseJSON.errors)
        },
    });
})

formEditPassword.addEventListener('submit', function (e) {
    e.preventDefault();
    $(`#FormEditPassword p`).addClass('d-none').text('');
    $(`#FormEditPassword input , #FormEditPassword select`).removeClass('invalid')

    let data = new FormData(this);

    $(this).addClass('loading');

    $.ajax({
        url: '/admin/editPassword',
        type: "post",
        data: data,
        success: (response) => {
            $(this).removeClass('loading');
            showMessage('success', response.message);
            $('#FormEditPassword input').val('');
        },

        error: (response) => {
            $(this).removeClass('loading');
            showErrorInputs('FormEditPassword', response.responseJSON.errors)
        },
    });
})

function getDataItem(typeData, itemId) {
    let data = {
        item_id: itemId,
        type: typeData
    }

    $.ajax({
        url: '/admin/getDataItem',
        type: "post",
        data: data,
        success: (response) => {
            functionModelOffcanvas[typeData](response);
            dataModel[typeData].push(response);
        },

        error: (response) => {
            showMessage('error', response.responseJSON.message);
        },
    });
}

window.insertDataOffcanvas = function (id, type) {
    let existsData = dataModel[type],
        data = existsData.find((item) => item.id == id);

    if (data) {
        functionModelOffcanvas[type](data);
        return;
    }

    $('.offcanvas').html(`
        <div class="loading w-100 h-100 d-flex justify-content-center align-items-center">
            <div class="loading-content">
                <div class="spinner-grow" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <div class="spinner-grow" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <div class="spinner-grow" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <div class="spinner-grow" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <div class="spinner-grow" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        </div>
    `);

    getDataItem(type, id);

}

function insertClient(client) {
    let contentBan = client.is_banned ? `<button class="button-outline danger btn w-50" onclick="fireBan('${client.id}', 'client' , 'Unban')">Unban</button>` : `<button class="button-outline danger btn w-50" onclick="fireBan('${client.id}', 'client' , 'Ban')">Ban</button>`;

    $('#detailPanelClient').html(`
        <div class="offcanvas-header">
            <div class="info">
                <h2 class="fs-5 m-0" id="detailPanelClientTitle">${client.name}</h2>
                <p class="mb-0 text-2" id="detailPanelClientSubtitle">Client #${client.id.toUpperCase().slice(-8)}</p>
            </div>
            <button class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>

        <div class="offcanvas-body" id="detailPanelClientBody">
            <h3 class="detail-heading mb-3">Contact</h3>
            <div class="detail-list mb-4">
                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Email</span>
                    <span>${client.email}</span>
                </div>
                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Phone</span>
                    <span>${client.phone}</span>
                </div>
                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Address</span>
                    <span title="${client.address}">${client.address.slice(0, 20)}...</span>
                </div>
                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Gender</span>
                    <span>${client.gender}</span>
                </div>
                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Birth date</span>
                    <span>${client.birth_date}</span>
                </div>
            </div>

            <h3 class="detail-heading mb-3">Account</h3>
            <div class="detail-list mb-4">
                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Wallet</span>
                    <span>EGP ${client.wallet}</span>
                </div>
                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Online</span>
                    <span>${client.online ? 'Online' : 'Offline '}</span>
                </div>
                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Ban status</span>
                    <span>${client.is_banned ? 'Banned' : 'Active'}</span>
                </div>
            </div>
        </div>
        <div class="offcanvas-footer p-3 d-flex justify-content-center" id="detailPanelFooter">
            ${contentBan}
        </div>
    `)
}

function insertFixer(fixer) {
    let additionalBtn = fixer.approved ? '' : `<button class="btn btn-approve btn me-2 w-50" onclick="fireApprove('${fixer.id}', 'fixer' , 'Approve')" >Approve fixer</button>`;
    let contentBan = fixer.is_banned ? `<button class="danger btn w-50" onclick="fireBan('${fixer.id}', 'fixer' , 'Unban')">Unban</button>` : `<button class="danger btn w-50" onclick="fireBan('${fixer.id}', 'fixer' , 'Ban')">Ban</button>`;

    $('#detailPanelFixer').html(`
        <div class="offcanvas-header">
            <div class="info">
                <h2 class="fs-5 m-0" id="detailPanelFixerTitle">${fixer.name}</h2>
                <p class="mb-0 text-2" id="detailPanelFixerSubtitle">Fixer #${fixer.id.toUpperCase().slice(-8)}</p>
            </div>
            <button class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>

        <div class="offcanvas-body" id="detailPanelFixerBody">
            <h3 class="detail-heading mb-3">Contact</h3>
            <div class="detail-list mb-4">
                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Email</span>
                    <span>${fixer.email}</span>
                </div>
                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Phone</span>
                    <span>${fixer.phone}</span>
                </div>
                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Gender</span>
                    <span>${fixer.gender}</span>
                </div>
                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Birth date</span>
                    <span>${fixer.birth_date}</span>
                </div>
            </div>

            <h3 class="detail-heading mb-3">Account</h3>
            <div class="detail-list mb-4">
                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Specialty</span>
                    <span>${fixer.specialty}</span>
                </div>

                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">City</span>
                    <span>${fixer.city}</span>
                </div>

                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Reviewing cost</span>
                    <span>EGP ${fixer.reviewing_cost}</span>
                </div>
                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Wallet</span>
                    <span>EGP ${fixer.wallet}</span>
                </div>

                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Average rating</span>
                    <span> ${fixer.rate ? fixer.rate + '/5' : 'Not Rated'}</span>
                </div>

                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Bio</span>
                    <span title="${fixer.bio}"> ${fixer.bio.slice(0, 30)}...</span>
                </div>

                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Online</span>
                    <span>${fixer.online ? 'Online' : 'Offline '}</span>
                </div>

                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Approval</span>
                    <span>${fixer.approved ? 'Approved' : 'Pending'}</span>
                </div>

                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Ban status</span>
                    <span>${fixer.is_banned ? 'Banned' : 'Active'}</span>
                </div>
            </div>
        </div>
        <div class="offcanvas-footer p-3 d-flex justify-content-center align-items-center" id="detailPanelFooter">
            ${additionalBtn}
            ${contentBan}
        </div>
    `);
}

function insertAdmin(admin) {
    let authCreatedAt = new Date(authUser.created_at),
        adminCreatedAt = new Date(admin.created_at),
        formattedDate = new Date(admin.created_at)
            .toISOString()
            .slice(0, 10),
        contentBan = '',
        juniorContent = '';


    if (authCreatedAt > adminCreatedAt) {
        contentBan = `<p class="canBan"><i class="fa-solid fa-lock me-1"></i> Created earlier than you: seniors cannot be banned by you</p>`;
        juniorContent = 'Senior to you'
    } else {
        juniorContent = 'Junior to you';
        contentBan = admin.is_banned ? `<button class="button-outline danger btn w-100" onclick="fireBan('${admin.id}', 'admin' , 'Unban')">Unban</button>` : `<button class="button-outline danger btn w-100" onclick="fireBan('${admin.id}', 'admin' , 'Ban')">Ban</button>`;
    }

    $('#detailPanelAdmin').html(`
        <div class="offcanvas-header">
            <div class="info">
                <h2 class="fs-5 m-0" id="detailPanelClientTitle">${admin.name}</h2>
                <p class="mb-0 text-2" id="detailPanelClientSubtitle">Client #${admin.id.toUpperCase().slice(-8)}</p>
            </div>
            <button class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>

        <div class="offcanvas-body" id="detailPanelClientBody">
            <h3 class="detail-heading mb-3">Account</h3>
            <div class="detail-list mb-4">
                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Email</span>
                    <span>${admin.email}</span>
                </div>

                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Gender</span>
                    <span>${admin.gender}</span>
                </div>

                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Created</span>
                    <span>${formattedDate}</span>
                </div>

                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Email verified</span>
                    <span>${admin.email_verified_at ? 'Yes' : 'No'}</span>
                </div>

                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Online</span>
                    <span>${admin.online ? 'Online' : 'Offline '}</span>
                </div>

                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Ban status</span>
                    <span>${admin.is_banned ? 'Banned' : 'Active'}</span>
                </div>

                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Seniority</span>
                    <span>${juniorContent}</span>
                </div>

            </div>
        </div>
        <div class="offcanvas-footer p-3 text-center" id="detailPanelFooter">${contentBan}</div>
    `)
}

function insertOrder(order) {
    let formattedDate = new Date(order.created_at)
        .toISOString()
        .slice(0, 10),
        contentOrderStatus = '',
        status = ['priced', 'accepted', 'finished', 'refused'],
        totalCost = order.status === 'refused'
            ? order.reviewing_cost
            : order.fixer_cost + order.tools_cost,

        fixerShared = totalCost * 0.7,
        platformShared = totalCost * 0.3;


    if (status.includes(order.status)) {
        contentOrderStatus = `
            <div class="d-flex bodyInfo justify-content-between align-items-center">
                <span class="text-2 head">Fixer cost</span>
                <span>${order.fixer_cost ?? 'Not priced'}</span>
            </div>


            <div class="d-flex bodyInfo justify-content-between align-items-center">
                <span class="text-2 head">Tools cost</span>
                <span>${order.tools_cost ?? 'Not priced'}</span>
            </div>

            <div class="d-flex bodyInfo justify-content-between align-items-center">
                <span class="text-2 head">Service total</span>
                <span>${totalCost.toFixed(2)}</span>
            </div>

            <div class="d-flex bodyInfo justify-content-between align-items-center">
                <span class="text-2 head">Fixer share (70%, projected)</span>
                <span>${fixerShared.toFixed(2)}</span>
            </div>


            <div class="d-flex bodyInfo justify-content-between align-items-center">
                <span class="text-2 head">Platform share (30%, projected)</span>
                <span>${platformShared.toFixed(2)}</span>
            </div>
        `;
    } else {
        contentOrderStatus = `                
            <div class="d-flex bodyInfo justify-content-between align-items-center">
                <span class="text-2 head">Fixer cost</span>
                <span>Not priced yet</span>
            </div>


            <div class="d-flex bodyInfo justify-content-between align-items-center">
                <span class="text-2 head">Tools cost</span>
                <span>Not priced yet</span>
            </div>`;
    }

    $('#detailPanelOrder').html(`
        <div class="offcanvas-header">
            <div class="info">
                <h2 class="fs-5 m-0" id="detailPanelFixerTitle">Order #${order.id.slice(-8).toUpperCase()}</h2>
                <p class="mb-0 text-2" id="detailPanelFixerSubtitle">${ucfirst(order.status)} . Create ${formattedDate}</p>
            </div>
            <button class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>

        <div class="offcanvas-body" id="detailPanelFixerBody">
            <h3 class="detail-heading mb-3">Order</h3>
            <div class="detail-list mb-4">
                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Details</span>
                    <span>${order.details.slice(0, 30)}...</span>
                </div>
                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Scheduled</span>
                    <span>${order.scheduled_at}</span>
                </div>
                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Client notes</span>
                    <span>${order.notes ?? 'None'}</span>
                </div>
                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Rating</span>
                    <span>${order.rate ?? 'Not Rated'}</span>
                </div>
            </div>

            <h3 class="detail-heading mb-3">Client</h3>
            <div class="detail-list mb-4">
                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Name</span>
                    <span>${order.client.name}</span>
                </div>

                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Phone</span>
                    <span>${order.client.phone}</span>
                </div>
            </div>

            <h3 class="detail-heading mb-3">Fixer</h3>
            <div class="detail-list mb-4">
                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Name</span>
                    <span>${order.fixer.name}</span>
                </div>

                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Specialty</span>
                    <span>${order.fixer.specialty}</span>
                </div>


                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Phone</span>
                    <span>${order.fixer.phone}</span>
                </div>
            </div>

            <h3 class="detail-heading mb-3">Financial breakdown</h3>
            <div class="detail-list mb-4">
                <div class="d-flex bodyInfo justify-content-between align-items-center">
                    <span class="text-2 head">Reviewing cost</span>
                    <span>${order.reviewing_cost}</span>
                </div>
                ${contentOrderStatus}
            </div>
        </div>
    `)
}


function toggleBanUser(typeUser, userId) {
    let data = {
        user_id: userId,
        type: typeUser
    }

    showMessage('success', "please wait don't close the page until the process is completed");
    $(`table tbody[data-type=${typeUser}s] tr[data-id=${userId}]`).addClass('hide')
    $(`.offcanvas.show button`).addClass('hide')

    $.ajax({
        url: '/admin/toggleBanUser',
        type: "post",
        data: data,
        success: (response) => {
            let data = response.user,
                objUser = dataModel[typeUser].find((item) => item.id == userId);

            $(`table tbody[data-type=${typeUser}s] tr[data-id=${userId}] span[data-status]`)
                .removeClass('refused finished')
                .addClass(data.is_banned ? 'refused' : 'finished')
                .html(`<i class="fa-solid ${data.is_banned ? 'fa-user-slash' : 'fa-user-check'}"></i> ${data.is_banned ? 'Banned' : 'Active'}`)

            offcanvasModel(true);
            showMessage('success', response.message);
            $(`.offcanvas.show button`).removeClass('hide')
            $(`table tbody[data-type=${typeUser}s] tr[data-id=${userId}]`).removeClass('hide')
            objUser.is_banned = data.is_banned;
        },

        error: (response) => {
            showMessage('error', response.responseJSON.message);
            $(`.offcanvas.show button`).addClass('hide')
            $(`table tbody[data-type=${typeUser}s] tr[data-id=${userId}]`).removeClass('hide')
        },
    });
}

window.fireBan = function (userId, typeUser, status) {
    confirmMessage(status, function () {
        toggleBanUser(typeUser, userId);
    });
}

function confirmMessage(hent, callBackFun) {
    Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: `Yes, ${hent} it!`,
        cancelButtonText: "Cancel",
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
            callBackFun();
        }
    });
}

function offcanvasModel(status) {
    let offcanvasElement = document.querySelector('.offcanvas.show');
    let offcanvas = offcanvasElement ? Offcanvas.getInstance(offcanvasElement) : null;
    if (status) {
        offcanvas?.hide()
        return;
    }

    offcanvas?.show()
}

function approvedFixer(typeUser, fixerId) {
    let data = {
        fixer_id: fixerId,
        type: typeUser
    }

    showMessage('success', "please wait don't close the page until the process is completed");
    $(`.offcanvas.show button`).addClass('hide')
    $(`table tbody[data-type=${typeUser}s] tr[data-id=${fixerId}]`).addClass('hide')

    $.ajax({
        url: '/admin/approvedFixer',
        type: "post",
        data: data,
        success: (response) => {
            let data = response.fixer,
                objUser = dataModel[typeUser].find((item) => item.id == fixerId);

            $(`table tbody[data-type=${typeUser}s] tr[data-id=${fixerId}] span[data-status-approve]`)
                .removeClass('priced finished')
                .addClass(!data.approved ? 'priced' : 'finished')
                .html(`<i class="fa-solid ${!data.approved ? 'fa-hourglass-half' : 'fa-person-circle-check'}"></i> ${!data.approved ? 'Pending' : 'Approved'}`)

            offcanvasModel(true);
            showMessage('success', response.message);
            $(`.offcanvas.show button`).removeClass('hide')
            $(`table tbody[data-type=${typeUser}s] tr[data-id=${fixerId}]`).removeClass('hide')
            objUser.approved = data.approved;
        },

        error: (response) => {
            showMessage('error', response.responseJSON.message);
            $(`.offcanvas.show button`).removeClass('hide')
            $(`table tbody[data-type=${typeUser}s] tr[data-id=${fixerId}]`).removeClass('hide')
        },
    });
}

window.fireApprove = function (fixerId, typeUser, status) {
    confirmMessage(status, function () {
        approvedFixer(typeUser, fixerId);
    });
}