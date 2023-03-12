<script type="text/javascript">
	(function($) {
        "use script";
        // const form = document.querySelector('.projectInputForm');
        // // const scopeAddBtn = document.querySelector('#scopeAddBtn');
        // // const riskAddBtn = document.querySelector('.riskAddBtn');
        // //const project_objective = document.querySelector('#project_objective_id');
        // // const projectTypeId = document.querySelector('#projectTypeId');

        // if (form.getAttribute('data-method') === 'put') {
        //     $.ajax({
        //         type: 'get',
        //         url: $('select[name="department[]"]').attr('data-browse'),
        //         success: function(data) {
        //             if (data.status === 200) {
        //                 $('select[name="department[]"]').select2().val(data.value).trigger('change')
        //             }
        //         }
        //     })

        //     $.ajax({
        //         type: 'get',
        //         url: $('select[name="project_boards[]"]').attr('data-browse'),
        //         success: function(data) {
        //             //console.log(data);
        //             if (data.status === 200) {
        //                 $('select[name="project_boards[]"]').select2().val(data.value).trigger('change')
        //             }
        //         }
        //     })
        // }

        // const fromSections = document.querySelectorAll('.fromSection');
        // let step = 1;

        // const formSectionView = (value) => {
        //     let activesection = document.querySelector('.activeSection');
        //     if (!activesection) {
        //         Array.from(fromSections).map((item, key) => {
        //             if (key === 0) {
        //                 item.classList.add('activeSection');
        //                 item.classList.remove('d-none');
        //             }
        //         })
        //     } else if (value === 'next') {
        //         for (key = 0; key < fromSections.length; key++) {
        //             let item = fromSections[key]
        //             if (item.classList.contains('activeSection')) {
        //                 item.classList.remove('activeSection');
        //                 item.classList.add('d-none');
        //                 let nextItemKey = key + 1;
        //                 fromSections[nextItemKey].classList.add('activeSection');
        //                 fromSections[nextItemKey].classList.remove('d-none');
        //                 break;
        //             }
        //         }
        //     } else if (value === 'back') {
        //         for (key = 0; key < fromSections.length; key++) {
        //             let item = fromSections[key]
        //             if (item.classList.contains('activeSection')) {
        //                 item.classList.remove('activeSection');
        //                 item.classList.add('d-none');
        //                 let backItemKey = key - 1;
        //                 fromSections[backItemKey].classList.add('activeSection');
        //                 fromSections[backItemKey].classList.remove('d-none');
        //                 break;
        //             }
        //         }
        //     }
        // }

        // let nextBtn = document.querySelector('#nextStepActionBtn');
        // let backBtn = document.querySelector('#backStepActionBtn');

        // nextBtn.onclick = (e) => {
        //     var valid = stepValidation();
        //     if(valid){
        //         step++
        //         if (step >= fromSections.length) {
        //             nextBtn.setAttribute('disabled', "disabled");
        //         }

        //         if (step == 2) {
        //             scopeStore();
        //         }

        //         budgetStore();
        //         sectionStore(step);

        //         backBtn.removeAttribute('disabled');
        //         backBtn.style.display = 'block';
        //         formSectionView('next')
        //         if (step == 3) {
        //             removeDeliverables();
        //             projectDateStore();
        //             deliverablesWeightageValidator();
        //             deliverablesBudgetValidator();
        //             budgetGet();
        //         }
        //         document.querySelector("input[name=step]").value = step;
        //     }
        // };

        //validations start
        // const stepValidation = () => {

        //     let activeSection = document.querySelector(".activeSection");
        //     let inputs = activeSection.querySelectorAll("input");
        //     let selects = activeSection.querySelectorAll("select");
        //     let textareas = activeSection.querySelectorAll("textarea");

        //     let inputBoxAlert = []
        //     inputs.forEach(input=>{
        //         if(input.getAttribute('data-input') === "recommended" && input.value === ""){
        //             inputBoxAlert.push({
        //                 name: input.getAttribute('valid-title')
        //             })
        //         }
        //     })

        //     selects.forEach(input=>{
        //         if(input.getAttribute('data-input') === "recommended" && input.value === ""){
        //             inputBoxAlert.push({
        //                 name: input.getAttribute('valid-title')
        //             })
        //         }
        //     })

        //     textareas.forEach(input=>{
        //         if(input.getAttribute('data-input') === "recommended" && input.value === ""){
        //             inputBoxAlert.push({
        //                 name: input.getAttribute('valid-title')
        //             })
        //         }
        //     })

        //     if(inputBoxAlert.length > 0){
        //         inputBoxAlert.forEach(item=>{
        //             toastr.error(`${item.name.replaceAll("[]","")} can't empty. Please fill that input field.`, 'Error!')
        //         });
        //         return false;
        //     }
        //     return true;
        // };
        //end validations

        // backBtn.onclick = (e) => {
        //     step--
        //     if (step === 1) {
        //         backBtn.setAttribute('disabled', "disabled");
        //         backBtn.style.display = 'none';
        //     }
        //     sectionStore(step)
        //     nextBtn.removeAttribute('disabled');
        //     formSectionView('back')
        //     document.querySelector("input[name=step]").value = step;
        // };


        // projectTypeId.onchange = () => {
        //     if ($('#projectTypeId').attr('data-new-project') == 1) {
        //         var risks = $('#projectTypeId').find(':selected').attr('data-risks').split('|');
        //         var phases = $('#projectTypeId').find(':selected').attr('data-phases').split('|');

        //         $(".riskContainer").html('');
        //         $.each(risks, function(index, risk) {
        //             $(".riskContainer").append('<li>\n' +
        //                 '<div>\n' +
        //                 '<input type="text" name="risk[]" class="form-control riskName new" value="' +
        //                 (risk) + '" placeholder="Risk Name" />\n' +
        //                 '<button type="button" class="btn btn-danger btn-sm riskRemoveBtn rounded"><i class="las la-times"></i></button>\n' +
        //                 '</div>\n' +
        //                 '</li>');
        //             //removeRisk();
        //         });
        //         $('.riskContainer li:last-child').find('input').get(0).focus();

        //         phaseStore(phases);
        //     }
        // }

        // scopeAddBtn.onclick = () => {
        //     $(".inScopeContainer").append('<li>\n' +
        //         '<div>\n' +
        //         '<input type="text" name="scope[]" class="form-control scopeName new" placeholder="Deliverable" data-input="recommended" valid-title="Deliverable"/>\n' +
        //         '<button type="button" class="btn btn-danger btn-sm scopeRemoveBtn rounded"><i class="las la-times"></i></button>\n' +
        //         '</div>\n' +
        //         '</li>');
        //     $('.inScopeContainer li:last-child').find('input').get(0).focus();
        //     removeScope();

        //     distributeWeightage();
        // }

        // const removeScope = () => {
        //     let scopeRemoveBtn = document.querySelectorAll(".scopeRemoveBtn");
        //     Array.from(scopeRemoveBtn).map(item => {
        //         item.addEventListener("click", (e) => {
        //             e.preventDefault()
        //             if (item.hasAttribute("data-role")) {
        //                 swal({
        //                     title: "{{__('Are you sure?')}}",
        //                     text: "{{__('Once you delete, You can not recover this data and related files.')}}",
        //                     icon: "warning",
        //                     dangerMode: true,
        //                     buttons: {
        //                         cancel: true,
        //                         confirm: {
        //                             text: "Delete",
        //                             value: true,
        //                             visible: true,
        //                             closeModal: true
        //                         },
        //                     },
        //                 }).then((value) => {
        //                     if (value) {
        //                         $.ajax({
        //                             type: 'delete',
        //                             url: item.getAttribute('data-role'),
        //                             success: function(data) {
        //                                 if (data.status === 200) {
        //                                     notify(data.message, 'success')
        //                                     item.parentElement.parentElement
        //                                     .remove()
        //                                 }
        //                             }
        //                         })
        //                     }
        //                 });
        //             } else {
        //                 item.parentElement.parentElement.remove()
        //             }

        //             distributeWeightage();
        //         })
        //     })
        // }

        // const removeDeliverables = () => {
        //     let removeBtn = document.querySelectorAll('.deliverablesRemoveBtn');
        //     Array.from(removeBtn).map(item => {
        //         item.onclick = (e) => {
        //             e.preventDefault()
        //             e.target.parentElement.parentElement.remove();
        //             $('.deliverablesContainer tr:last-child').find('.deliverablesName').get(0).focus();

        //             distributeWeightage();
        //         }
        //     })
        // }

        // Array.from(document.querySelectorAll('.deliverablesRemoveBtnFromServer')).map(item => {
        //     item.addEventListener('click', function(e) {
        //         swal({
        //             title: "{{__('Are you sure?')}}",
        //             text: "{{__('Once you delete, You can not recover this data and related files.')}}",
        //             icon: "warning",
        //             dangerMode: true,
        //             buttons: {
        //                 cancel: true,
        //                 confirm: {
        //                     text: "Delete",
        //                     value: true,
        //                     visible: true,
        //                     closeModal: true
        //                 },
        //             },
        //         }).then((value) => {
        //             if (value) {
        //                 $.ajax({
        //                     type: 'delete',
        //                     url: e.target.getAttribute('data-role'),
        //                     success: function(data) {
        //                         if (data.status === 200) {
        //                             notify(data.message, 'success')
        //                             e.target.closest('tr').remove();
        //                         }
        //                     }
        //                 })
        //             }
        //         });
        //     })
        // });

        // riskAddBtn.onclick = () => {
        //     $(".riskContainer").append('<li>\n' +
        //         '<div>\n' +
        //         '<input type="text" name="risk[]" class="form-control riskName new" placeholder="Risk Name" />\n' +
        //         '<button type="button" class="btn btn-danger btn-sm riskRemoveBtn rounded"><i class="las la-times"></i></button>\n' +
        //         '</div>\n' +
        //         '</li>');
        //     $('.riskContainer li:last-child').find('input').get(0).focus();
        //     removeRisk();
        // }

        // const removeRisk = () => {
        //     let riskRemoveBtn = document.querySelectorAll(".riskRemoveBtn");
        //     Array.from(riskRemoveBtn).map(item => {
        //         item.addEventListener("click", (e) => {
        //             e.preventDefault();
        //             item.parentElement.parentElement.remove()
        //         })
        //     });
        // }

        // removeRisk()

        // document.querySelector('.deliverablesAddBtn').onclick = (e) => {
        //     $('.deliverablesContainer').append('<tr>\n' +
        //         '<td>\n' +
        //         '<input type="text" name="deliverables_name[]" class="form-control deliverablesName" placeholder="Phase Name" data-input="recommended" valid-title="Budget"/>\n' +
        //         '</td>\n' +
        //         '<td>\n' +
        //         '<input type="number" name="weightage[]" class="form-control deliverablesWeightage" placeholder="Weightage" data-input="recommended" valid-title="Deliverable Weightage"/>\n' +
        //         '</td>\n' +
        //         '<td>\n' +
        //         `<input type="number" class="form-control days" min="0" max="999" value="0" onchange="getEndDate($(this))" onkeyup="getEndDate($(this))" />`+
        //         '</td>\n' +
        //         '<td>\n' +
        //         '<input type="date" name="d_start_date[]" class="form-control dStartDate start_date" onchange="getEndDate($(this))" data-input="recommended" valid-title="Deliverable Start Date"/>\n' +
        //         '</td>\n' +
        //         '<td>\n' +
        //         '<input type="date" name="d_end_date[]" class="form-control dEndDate end_date" data-input="recommended" valid-title="Deliverable End Date"/>\n' +
        //         '</td>\n' +
        //         '<td>\n' +
        //         '<input type="text" name="d_budget[]" class="form-control dBudget mask-money" data-input="recommended" valid-title="Deliverable Budget"/>\n' +
        //         '</td>\n' +
        //         '<td>\n' +
        //         '<button type="button" class="btn btn-danger btn-sm deliverablesRemoveBtn">&times;</button>\n' +
        //         '</td>\n' +
        //         '</tr>');

        //     removeDeliverables();
        //     // deliverablesTimelineValidator();
        //     deliverablesBudgetValidator();
        //     deliverablesWeightageValidator();


        //     $('.deliverablesContainer tr:last-child').find('.deliverablesName').get(0).focus();

        //     distributeWeightage();
        //     setStartEndDate();

        //     $('.mask-money').maskMoney({thousands:'', decimal:'.',allowZero: true,allowEmpty:true});
        // }

        // const setStartEndDate = () => {
        //     let startDate = $('#startDate').val();
        //     let endDate = $('#endDate').val();
        //     $(".dStartDate").attr({"max" : endDate,"min" : startDate,"value":startDate});
        //     $(".dEndDate").attr({"max" : endDate,"min" : startDate,"value":endDate});
        // }

        // const deliverablesBudgetValidator = () => {
        //     let deliverableBudgets = document.querySelectorAll('.dBudget')
        //     Array.from(deliverableBudgets).map(item => {
        //         item.onkeyup = (e) => {
        //             let projectFullBudget = parseInt(document.querySelector(".totalBudget").innerText.replaceAll(',',''));
        //             let remainingBudget = document.querySelector(".remainingBudget");
        //             let total = 0
        //             Array.from(deliverableBudgets).map(sumItem => {
        //                 let mySumInt = sumItem.value;
        //                 total += parseInt(mySumInt.replaceAll(',','') ? mySumInt.replaceAll(',','') : 0);
        //             })

        //             if (total > projectFullBudget) {    
        //                 let value = e.target.value;
        //                 total -= value;
        //                 e.target.value = '';
        //                 toastr.warning(
        //                     'Deliverables budget should not be greater than Project’s Budget.',
        //                     'Warning!');
        //                 e.target.focus();
        //             }
        //             remainingBudget.innerHTML = formatMoneyMusking(total,2,'BDT');
        //         }

        //         item.onkeydown = (e) => {
        //             let projectFullBudget = parseInt(document.querySelector(".totalBudget").innerText.replaceAll(',',''));
        //             let remainingBudget = document.querySelector(".remainingBudget");
        //             let total = 0
        //             Array.from(deliverableBudgets).map(sumItem => {
        //                  var mySumInt = sumItem.value;
        //                 total += parseInt(mySumInt.replaceAll(',','') ? mySumInt.replaceAll(',','') : 0);
        //             })

        //             if (total > projectFullBudget) {
        //                 let value = e.target.value;
        //                 total -= value
        //                 e.target.value = '';
        //                 toastr.warning(
        //                     'Deliverables budget should not be greater than Project’s Budget.',
        //                     'Warning!');
        //                 e.target.focus();
        //             }
        //             remainingBudget.innerHTML = formatMoneyMusking(total,2,'BDT');
        //         }
        //     })
        // }


        // const deliverablesWeightageValidator = () => {
        //     let deliverableWeightages = document.querySelectorAll('.deliverablesWeightage')
        //     let remainingWeight = document.querySelector(".remainingWeight")
        //     Array.from(deliverableWeightages).map(item => {

        //         item.onkeyup = (e) => {
        //             let projectWeightage = 100;
        //             let total = 0
        //             Array.from(deliverableWeightages).map(sumItem => {
        //                 total += parseInt(sumItem.value ? sumItem.value : 0);
        //             })

        //             if (total > parseInt(projectWeightage)) {
        //                 let value = e.target.value;
        //                 total -= value
        //                 e.target.value = '';
        //                 toastr.warning('Deliverables weight should not be greater than 100.',
        //                     'Warning!');
        //                 e.target.focus();
        //             }
        //             remainingWeight.innerHTML = total;
        //         }
        //         item.onkeydown = (e) => {
        //             let projectWeightage = 100;
        //             let total = 0
        //             Array.from(deliverableWeightages).map(sumItem => {
        //                 total -= parseInt(sumItem.value ? sumItem.value : 0);
        //             })

        //             if (total > parseInt(projectWeightage)) {
        //                 let value = e.target.value;
        //                 total -= value
        //                 e.target.value = '';
        //                 toastr.warning('Deliverables weight should not be greater than 100.',
        //                     'Warning!');
        //                 e.target.focus();
        //             }
        //             remainingWeight.innerHTML = total;
        //         }
        //     })
        // }

        // const deliverablesBudgetBellowValidator = (activeSection, sectionForm, inputs) => {
        //     let deliverableWeightages = document.querySelectorAll('input[name="weightage[]"]')
        //     let projectWeightage = 100;
        //     let total = 0
        //     Array.from(deliverableWeightages).map(item => {
        //         total += parseInt(item.value ? item.value : 0);
        //     })

        //     if (total !== parseInt(projectWeightage)) {
        //         swal({
        //             icon: 'warning',
        //             text: 'Total Weightage value is smaller than 100%.',
        //             buttons: {
        //                 cancel: true,
        //                 confirm: {
        //                     text: "Proceed",
        //                     value: true,
        //                     visible: true,
        //                     closeModal: true
        //                 },
        //             },
        //         }).then((value) => {
        //             if (value) {
        //                 sectionForm.submit()
        //             }
        //         });
        //     } else {
        //         sectionForm.submit()
        //     }
        // }

        // data-input="recommended"
        // form.onsubmit = (e) => {
        //     e.preventDefault();

        //     var save_button = $('.save-button');
        //     save_button.attr('disabled', 'disabled');
        //     save_button.html('<i class="las la-spinner"></i>&nbsp;Please wait...');


        //     let activeSection = document.querySelector(".activeSection");
        //     let inputs = activeSection.querySelectorAll("input");
        //     let selects = activeSection.querySelectorAll("select");
        //     let textareas = activeSection.querySelectorAll("textarea");

        //     let inputBoxAlert = []
        //     inputs.forEach(input => {
        //         if (input.getAttribute('data-input') === "recommended" && input.value === "") {
        //             inputBoxAlert.push({
        //                 name: input.getAttribute('valid-title')
        //             })
        //         }
        //     })

        //     selects.forEach(input => {
        //         if (input.getAttribute('data-input') === "recommended" && input.value === "") {
        //             inputBoxAlert.push({
        //                 name: input.getAttribute('valid-title')
        //             })
        //         }
        //     })

        //     textareas.forEach(input => {
        //         if (input.getAttribute('data-input') === "recommended" && input.value === "") {
        //             inputBoxAlert.push({
        //                 name: input.getAttribute('valid-title')
        //             })
        //         }
        //     })

        //     if (inputBoxAlert.length > 0) {
        //         inputBoxAlert.forEach(item => {
        //             toastr.error(
        //                 `${item.name.replaceAll("[]","")} can't empty. Please fill that input field.`,
        //                 'Error!')
        //         });
        //         save_button.removeAttr('disabled');
        //         save_button.html('<i class="las la-check"></i>Save Only');
        //         return;
        //     } else {
        //         if (step == 3) {
        //             sessionStorage.removeItem("scopes");
        //             sessionStorage.removeItem("budget");
        //         }
        //     }

        //     var this_form = $('.projectInputForm');
        //     $.ajax({
        //         url: this_form.attr('action'),
        //         type: this_form.attr('method'),
        //         dataType: 'json',
        //         data: this_form.serializeArray(),
        //     })
        //     .done(function(response) {
        //         if(response.success){
        //             window.open(response.url, "_parent");
        //         }else{
        //             toastr.error(response.message, 'Error!');
        //             save_button.removeAttr('disabled');
        //             save_button.html('<i class="las la-check"></i>Save Only');
        //         }
        //     })
        //     .fail(function(response) {
        //         var messages = '<ul>';
        //         $.each(response.responseJSON.errors, function(index, val) {
        //             messages += "<li>"+val[0]+" can not be empty.</li>";
        //         });
        //         messages += '<li>Please fill these input fields.</li></ul>';
        //         toastr.error(messages, 'Error!');

        //         save_button.removeAttr('disabled');
        //         save_button.html('<i class="las la-check"></i>Save Only');
        //     });

        // }

        // const scopeStore = () => {
        //     var project = "{{ $project ? 1 : 0 }}";
        //     if (project == 0) {
        //         let scopes = [];
        //         document.querySelectorAll(".scopeName").forEach(item => {
        //             if (item.value !== "" && item.classList.contains("new")) {
        //                 scopes.push(item.value)
        //             }
        //         })
        //         sessionStorage.setItem("scopes", JSON.stringify(scopes))
        //         // scopeWiseDeliverablesCreate();
        //     }
        // }

        // const phaseStore = (phases) => {
        //     var project = "{{ $project ? 1 : 0 }}";
        //     if (project == 0) {
        //         let phases_array = [];
        //         phases.forEach(item => {
        //             phases_array.push(item);
        //         });

        //         //console.log(phases_array);
        //         sessionStorage.setItem("phases", JSON.stringify(phases_array));
        //         typeWiseDeliverablesCreate();
        //     }
        // }

        // const budgetStore = () => {
        //     sessionStorage.removeItem("budget");
        //     sessionStorage.setItem("budget", JSON.stringify(document.querySelector("#budget").value))
        // }

        // const sectionStore = (step) => {
        //     sessionStorage.setItem("active_section", step)
        // }

        // const projectDateStore = () => {
        //     let startDate = document.querySelector("#startDate").value;
        //     let endDate = document.querySelector("#endDate").value;
        //     let projectDate = {
        //         start_date: startDate,
        //         end_date: endDate
        //     }
        //     sessionStorage.setItem("project_date", JSON.stringify(projectDate));
        //     projectDateGet()
        // }

        // const projectDateGet = () => {
        //     let deliverablesStartDates = document.querySelectorAll(".dStartDate");
        //     deliverablesStartDates.forEach(item => {
        //         if(item.closest("tr").querySelector(".deliverablesName").classList.contains("new")){
        //             let projectDate = JSON.parse(sessionStorage.getItem("project_date"));
        //             item.value = projectDate.start_date;
        //             item.min = projectDate.start_date;
        //             item.max = projectDate.end_date;
        //             item.closest("tr").querySelector(".dEndDate").value = projectDate.end_date;
        //             item.closest("tr").querySelector(".dEndDate").min = projectDate.start_date;
        //             item.closest("tr").querySelector(".dEndDate").max = projectDate.end_date;
        //         }
        //     })
        // }

        // const budgetGet = () => {
        //     let totalBudget = document.querySelector(".totalBudget");
        //     let remainingBudget = document.querySelector(".remainingBudget");
        //     let projectFullBudget = parseInt(totalBudget.innerText);
        //     if (projectFullBudget >= 0) {
        //         budgetCalculation();
        //         weightCalculation();
        //     } else {
        //         totalBudget.innerHTML = JSON.parse(sessionStorage.getItem("budget"))
        //         remainingBudget.innerHTML = JSON.parse(sessionStorage.getItem("budget"))
        //     }
        // }

        // const budgetCalculation = () => {
        //     let totalBudget = document.querySelector(".totalBudget");
        //     let remainingBudget = document.querySelector(".remainingBudget");
        //     let projectFullBudget = parseInt(totalBudget.innerText);

        //     let deliverableBudgets = document.querySelectorAll('.dBudget')

        //     let total = 0
        //     Array.from(deliverableBudgets).map(sumItem => {
        //         total += parseInt(sumItem.value ? sumItem.value : 0);
        //     })

        //     if (total > projectFullBudget) {
        //         let value = e.target.value;
        //         total -= value
        //         e.target.value = 0;
        //         notify('Deliverables budget should not grater then Project\'s budget.', 'warning');
        //     }
        //     remainingBudget.innerHTML = (projectFullBudget - total);
        // }

        // const weightCalculation = () => {
        //     let deliverableWeightages = document.querySelectorAll('.deliverablesWeightage');
        //     let remainingWeight = document.querySelector(".remainingWeight")
        //     let projectWeightage = 100;
        //     let total = 0
        //     Array.from(deliverableWeightages).map(sumItem => {
        //         total += parseInt(sumItem.value ? sumItem.value : 0);
        //     })
        //     if (total > projectWeightage) {
        //         let value = e.target.value;
        //         total -= value
        //         e.target.value = 0;
        //         notify('Deliverables weight  should not grater then 100.', 'warning');
        //     }
        //     remainingWeight.innerHTML = (projectWeightage-total);
        // }

        // let isActiveSection = sessionStorage.getItem("active_section")
        // let scopes = JSON.parse(sessionStorage.getItem("scopes"))
        // if (isActiveSection) {
        //     step = isActiveSection
        //     Array.from(fromSections).map((item, key) => {
        //         if (key === (isActiveSection - 1)) {
        //             item.classList.add('activeSection');
        //             item.classList.remove('d-none');
        //         }
        //     })
        //     if (step >= fromSections.length) {
        //         nextBtn.setAttribute('disabled', "disabled");
        //     } else {
        //         nextBtn.removeAttribute('disabled');
        //     }
        //     if (step == 1) {
        //         backBtn.setAttribute('disabled', "disabled");
        //     } else {
        //         backBtn.removeAttribute('disabled');
        //     }

        //     let budget = JSON.parse(sessionStorage.getItem("budget"))
        //     document.querySelector("#budget").value = budget

        //     if (step == 3) {
        //         document.querySelector(".totalBudget").innerHTML = budget;
        //         document.querySelector(".remainingBudget").innerHTML = budget;
        //     }

        //     document.querySelectorAll(".scopeName").forEach(item => {
        //         if (item.classList.contains("new")) {
        //             item.closest("li").remove();
        //         }
        //     })

        //     // var new_project = "{{ $project ? 1 : 0 }}";
        //     // if(scopes.length > 0){
        //     //     scopes.forEach(scope => {
        //     //         $(".inScopeContainer").append('<li>\n' +
        //     //             '<div>\n' +
        //     //             `<input type="text" name="scope[]" class="form-control scopeName new" placeholder="Scope Name" data-input="recommended" valid-title="Scope" value="${scope}"/>\n` +
        //     //             '<button type="button" class="btn btn-danger btn-sm scopeRemoveBtn rounded"><i class="las la-times"></i></button>\n' +
        //     //             '</div>\n' +
        //     //             '</li>');
        //     //     })
        //     // }else if(new_project == 0){
        //     //     $(".inScopeContainer").append('<li>\n' +
        //     //         '<div>\n' +
        //     //         `<input type="text" name="scope[]" class="form-control scopeName new" placeholder="Scope Name" data-input="recommended" valid-title="Scope" value=""/>\n` +
        //     //         '<button type="button" class="btn btn-danger btn-sm scopeRemoveBtn rounded"><i class="las la-times"></i></button>\n' +
        //     //         '</div>\n' +
        //     //         '</li>');
        //     // }

        //     // removeScope()
        // } else {
        //     formSectionView()
        // }

        // const scopeWiseDeliverablesCreate = () => {
        //     document.querySelectorAll(".deliverablesName").forEach(item => {
        //         if (item.classList.contains("new")) {
        //             item.closest("tr").remove();
        //         }
        //     })

        //     let scopes = JSON.parse(sessionStorage.getItem("scopes"));
        //     scopes.forEach(scope => {
        //         $('.deliverablesContainer').append('<tr>\n' +
        //             '<td>\n' +
        //             `<input type="text" name="deliverables_name[]" class="form-control deliverablesName new" placeholder="Phase Name" data-input="recommended" valid-title="Phase Name" value="${scope}"/>\n` +
        //             '</td>\n' +
        //             '<td>\n' +
        //             '<input type="number" name="weightage[]" class="form-control deliverablesWeightage" placeholder="Weightage"  data-input="recommended" valid-title="Phase Weightage"/>\n' +
        //             '</td>\n' +
        //             '<td>\n' +
        //             `<input type="number" class="form-control days" min="0" max="999" value="0" onchange="getEndDate($(this))" onkeyup="getEndDate($(this))"/>`+
        //             '</td>\n' +
        //             '<td>\n' +
        //             '<input type="date" name="d_start_date[]" class="form-control dStartDate start_date" onchange="getEndDate($(this))" data-input="recommended" valid-title="Phase Start Date"/>\n' +
        //             '</td>\n' +
        //             '<td>\n' +
        //             '<input type="date" name="d_end_date[]" class="form-control dEndDate end_date" data-input="recommended" valid-title="Phase End Date"/>\n' +
        //             '</td>\n' +
        //             '<td>\n' +
        //             '<input type="text" name="d_budget[]" class="form-control dBudget mask-money" data-input="recommended" valid-title="Phase Budget"/>\n' +
        //             '</td>\n' +
        //             '<td>\n' +
        //             '<button type="button" class="btn btn-danger btn-sm deliverablesRemoveBtn">&times;</button>\n' +
        //             '</td>\n' +
        //             '</tr>');
        //             // if(step == 3) {
        //             //     projectDateGet();
        //             // }
        //     })

        //     removeDeliverables();
        //     deliverablesBudgetValidator();
        //     deliverablesWeightageValidator();
        //     $('.mask-money').maskMoney({thousands:'', decimal:'.',allowZero: true,allowEmpty:true});
        // }

        // const typeWiseDeliverablesCreate = () => {
        //     document.querySelectorAll(".deliverablesName").forEach(item => {
        //         if (item.classList.contains("new")) {
        //             item.closest("tr").remove();
        //         }
        //     });

        //     let phases = JSON.parse(sessionStorage.getItem("phases"));
        //     phases.forEach(phase => {
        //         $('.deliverablesContainer').append('<tr>\n' +
        //             '<td>\n' +
        //             `<input type="text" name="deliverables_name[]" class="form-control deliverablesName new" placeholder="Phase Name" value="${phase}" data-input="recommended" valid-title="Phase Name"/>\n` +
        //             '</td>\n' +
        //             '<td>\n' +
        //             '<input type="number" name="weightage[]" class="form-control deliverablesWeightage" placeholder="Weightage" data-input="recommended" valid-title="Phase Weightage"/>\n' +
        //             '</td>\n' +
        //             '<td>\n' +
        //             `<input type="number" class="form-control days" min="0" max="999" value="0" onchange="getEndDate($(this))" onkeyup="getEndDate($(this))"/>`+
        //             '</td>\n' +
        //             '<td>\n' +
        //             '<input type="date" name="d_start_date[]" class="form-control dStartDate start_date" onchange="getEndDate($(this))" data-input="recommended" valid-title="Phase Start Date"/>\n' +
        //             '</td>\n' +
        //             '<td>\n' +
        //             '<input type="date" name="d_end_date[]" class="form-control dEndDate end_date" data-input="recommended" valid-title="Phase End Date"/>\n' +
        //             '</td>\n' +
        //             '<td>\n' +
        //             '<input type="text" name="d_budget[]" class="form-control dBudget mask-money" data-input="recommended" valid-title="Phase Budget"/>\n' +
        //             '</td>\n' +
        //             '<td>\n' +
        //             '<button type="button" class="btn btn-danger btn-sm deliverablesRemoveBtn">&times;</button>\n' +
        //             '</td>\n' +
        //             '</tr>');
        //         // if(step == 3) {
        //         //     projectDateGet();
        //         // }
        //     })

        //     removeDeliverables();
        //     deliverablesBudgetValidator();
        //     deliverablesWeightageValidator();
        //     $('.mask-money').maskMoney({thousands:'', decimal:'.',allowZero: true,allowEmpty:true});
        // }

        // if (scopes) {
        //     // scopeWiseDeliverablesCreate();
        // }

        // var new_project = "{{ $project ? 1 : 0 }}";
        // let phases_exists = JSON.parse(sessionStorage.getItem("phases"));
        // if(phases_exists != null && phases_exists.length > 0 && new_project == 0){
        //     typeWiseDeliverablesCreate();
        // }

        // // removeScope()
        // budgetGet()
        // deliverablesBudgetValidator()
        // deliverablesWeightageValidator()

        // if (step == 1) {
        //     backBtn.style.display = 'none';
        // }
    })(jQuery);
</script>