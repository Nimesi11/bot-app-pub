@extends('layouts.base')
@extends('layouts.menu')
@include('layouts.breadcrumbs')

@section('content')
    <main class="content">
        @yield('breadcrumbs')
        <div class="mb-3">
            <label class="form-label">Название</label>
            <input type="text" class="form-control" id="inputName">
        </div>

        <div class="mb-3">
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1"
                       value="option1">
                <label class="form-check-label" for="inlineRadio1">Текстовое сообщение</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2"
                       value="option2">
                <label class="form-check-label" for="inlineRadio2">Медиа сообщение</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio3"
                       value="option3">
                <label class="form-check-label" for="inlineRadio3">Группа медиа файлов</label>
            </div>
        </div>
        <div class="mb-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="protectedContent">
                <label class="form-check-label" for="protectedContent">
                    Защитить сообщение от пересылки и копирования
                </label>
            </div>
        </div>

        <div class="mb-3 d-none" id="messageBlock">
            <div class="mb-3">
                <label for="messageText" class="form-label" id="labelMessageText">Текст сообщения (0 из 4090)</label>
                <textarea class="form-control" id="messageText" rows="3" maxlength="4090"></textarea>
            </div>
            <div class="mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" checked value="" id="webPagePreview">
                    <label class="form-check-label" for="webPagePreview">
                        Показывать превью ссылки
                    </label>
                </div>
            </div>
            <div class="mb-3">
                <label for="inputMessageTextType">Разметка</label>
                <select class="form-control" id="inputMessageTextType" name="timeZone" required>
                    @foreach($text['types'] as $textType)
                        <option value="{{ $textType['id'] }}">{{ $textType['name'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-check">
                <input class="form-check-input addButton" type="checkbox">
                <label class="form-check-label" for="form-check-input">
                    Добавить кнопки
                </label>
            </div>
        </div>

        <div class="mb-3 d-none" id="messageMedia">
            <div class="mb-3">
                <label class="form-label" for="mediaTitle" id="labelMediaCaption">Описание (0 из 1000)</label>
                <textarea class="form-control" id="mediaTitle" rows="3" maxlength="1000"></textarea>
            </div>
            <div class="mb-3">
                <label for="inputMessageMediaType">Тип файла</label>
                <select class="form-control" id="inputMessageMediaType" name="timeZone" required>
                    @foreach($media['types'] as $mediaType)
                        <option value="{{ $mediaType['type'] }}">{{ $mediaType['name'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="mediaFile" class="form-label">Медиа файл</label>
                <input type="file" class="form-control" id="mediaFile" name="mediaFile">
            </div>
            <div class="form-check">
                <input class="form-check-input addButton" type="checkbox">
                <label class="form-check-label" for="form-check-input">
                    Добавить кнопки
                </label>
            </div>
        </div>

        <div class="mb-3 d-none" id="messageMediaGroup">
            <div class="mb-3">
                <label class="form-label" for="mediaGroupTitle" id="labelMediaGroup">Описание (0 из 1000)</label>
                <textarea class="form-control" id="mediaGroupTitle" rows="3" maxlength="1000"></textarea>
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h3>Медиа файлы</h3>
                        <p>Загрузите документы:</p>
                        <div class="input-group mb-3">
                            <input type="file" class="form-control" id="fileInput">
                            <button class="btn btn-primary" id="uploadButton" type="button">Загрузить</button>
                        </div>
                        <div id="fileList" class="list-group">
                            <!-- Здесь будет отображаться список загруженных документов -->
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-3 d-none" id="messageButton">
            <div class="mb-3">
                <table class="table" data-reorderable-rows="true" data-use-row-attr-func="true">
                    <thead>
                    <tr>
                        <th scope="col">№</th>
                        <th scope="col">Надпись</th>
                        <th scope="col">Тип кнопки</th>
                        <th scope="col">Ссылка</th>
                        <th scope="col">Персональная ссылка</th>
                        <th scope="col">Строка</th>
                        <th scope="col">Колонка</th>
                        <th scope="col">Действия</th>
                    </tr>
                    </thead>
                    <tbody id="buttonTable">
                    </tbody>
                </table>
            </div>

            <div class="mb-3">
                <label class="form-label" for="buttonTitle">Надпись на кнопке</label>
                <input type="text" class="form-control" id="buttonTitle">
            </div>
            <div class="mb-3">
                <label for="buttonType">Тип кнопки</label>
                <select class="form-control" id="buttonType" name="buttonType" required>
                    @foreach($buttons['types'] as $buttonType)
                        <option value="{{ $buttonType['id'] }}">{{ $buttonType['name'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label" for="buttonRow">Строка</label>
                <input type="number" class="form-control" id="buttonRow">
            </div>
            <div class="mb-3">
                <label class="form-label" for="buttonColumn">Колонка</label>
                <input type="number" class="form-control" id="buttonColumn">
            </div>
            <div class="mb-3" id="buttonArgBlock">
                <label class="form-label" for="buttonArg">Ссылка</label>
                <input type="text" class="form-control" id="buttonArg">
            </div>
            <div class="mb-3" id="inputShareLink" style="display: none">
                <input type="hidden" class="form-control" id="buttonNumber" name="name">
                <label class="form-label" for="buttonShareLink">Ссылка для кнопки поделиться</label>
                <input type="text" class="form-control" id="buttonShareLink">
            </div>
            <div class="mb-3" id="inputShareText" style="display: none">
                <input type="hidden" class="form-control" id="buttonNumber" name="name">
                <label class="form-label" for="buttonShareLink">Текст для кнопки поделиться</label>
                <textarea class="form-control" id="buttonShareText" rows="3" maxlength="1000"></textarea>
            </div>
            <div class="form-check" id="checkboxDeepLink">
                <input class="form-check-input" id="inputDeepLink" type="checkbox">
                <label class="form-check-label" for="inputDeepLink">Персонализировать ссылку</label>
            </div>
            <div class="form-check" id="checkBoxShareReferralLink" style="display: none">
                <input class="form-check-input" id="inputShareReferralLink" type="checkbox">
                <label class="form-check-label" for="inputShareReferralLink">Использовать персональную реферальную
                    ссылку</label>
            </div>
            <div class="mb-3">
                <button type="submit" id="addBtn" class="btn btn-primary mt-3">Добавить кнопку</button>
            </div>
        </div>

        <div class="mb-3">
            <button type="submit" id="createBtn" class="btn btn-primary mt-3">Создать сообщение</button>
        </div>

        <div class="modal fade brokeLinkModal" tabindex="-1" role="dialog" aria-labelledby="replaceLink"
             aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Внимание!</h5>
                        <button type="button" class="close editItem" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class="closeBrokeLinkModal">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <span><b>Сообщение создано</b>, но в одной из кнопок есть неработающая ссылка!</span>
                            <span>Из-за этого сообщение не будет отправлено</span>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary closeBrokeLinkModal" data-dismiss="modal">
                                Закрыть
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let isText = false;
            let isMedia = false;
            let isMediaGroup = false;
            let buttons = [];
            let mediaGroup = [];
            const buttonTypes = @json($buttons['types']);
            const buttonCallback = 1;
            const buttonShare = 5;
            const buttonShareReferralLink = 6;

            $('#labelMessageText').text('Текст сообщения (' + $('#messageText').val().length + ' из 4090)');
            $('#labelMediaCaption').text('Текст сообщения (' + $('#mediaTitle').val().length + ' из 1000)');
            $('#labelMediaGroup').text('Текст сообщения (' + $('#mediaGroupTitle').val().length + ' из 1000)');

            $('#inlineRadio1').on('change', function () {
                const messageBlock = $('#messageBlock');
                if ($(this).is(':checked')) {
                    isText = true;
                    messageBlock.removeClass('d-none');
                } else {
                    messageBlock.addClass('d-none');
                }

                if (isMedia) {
                    isMedia = false;
                    const messageMedia = $('#messageMedia');
                    messageMedia.addClass('d-none');
                }

                if (isMediaGroup) {
                    isMediaGroup = false;
                    const messageMediaGroup = $('#messageMediaGroup');
                    messageMediaGroup.addClass('d-none');
                }

                $('#labelMessageText').text('Текст сообщения (' + $('#messageText').val().length + ' из 4090)');

                const messageButton = $('#messageButton');
                messageButton.addClass('d-none');
            });

            $('#inlineRadio2').on('change', function () {
                const messageMedia = $('#messageMedia');
                if ($(this).is(':checked')) {
                    isMedia = true;
                    messageMedia.removeClass('d-none');
                } else {
                    messageMedia.addClass('d-none');
                }

                if (isText) {
                    isText = false;
                    const messageBlock = $('#messageBlock');
                    messageBlock.addClass('d-none');
                }

                if (isMediaGroup) {
                    isMediaGroup = false;
                    const messageMediaGroup = $('#messageMediaGroup');
                    messageMediaGroup.addClass('d-none');
                }

                $('#labelMediaCaption').text('Текст сообщения (' + $('#mediaTitle').val().length + ' из 1000)');

                const messageButton = $('#messageButton');
                messageButton.addClass('d-none');
            });

            $('#inlineRadio3').on('change', function () {
                const messageMediaGroup = $('#messageMediaGroup');
                if ($(this).is(':checked')) {
                    isMediaGroup = true;
                    messageMediaGroup.removeClass('d-none');
                } else {
                    messageMediaGroup.addClass('d-none');
                }

                if (isText) {
                    isText = false;
                    const messageBlock = $('#messageBlock');
                    messageBlock.addClass('d-none');
                }

                if (isMedia) {
                    isMedia = false;
                    const messageMedia = $('#messageMedia');
                    messageMedia.addClass('d-none');
                }

                $('#labelMediaGroup').text('Текст сообщения (' + $('#mediaGroupTitle').val().length + ' из 1000)');

                const messageButton = $('#messageButton');
                messageButton.addClass('d-none');
            });

            $('.addButton').on('change', function () {
                const messageButton = $('#messageButton');
                if ($(this).is(':checked')) {
                    messageButton.removeClass('d-none');
                } else {
                    messageButton.addClass('d-none');
                }
            });

            $('#addBtn').on('click', function () {
                const titleVal = $('#buttonTitle').val();
                const argumentButton = $('#buttonArg');
                const typeVal = parseInt($('#buttonType').val(), 10);
                const row = parseInt($('#buttonRow').val(), 10);
                const column = parseInt($('#buttonColumn').val(), 10);
                let typeName = '';
                const deepLink = $('#inputDeepLink');
                const inputShareLink = $('#buttonShareLink').val();
                const inputShareText = $('#buttonShareText').val();
                const checkBoxShareReferralLink = $('#inputShareReferralLink');


                buttonTypes.forEach(function (item) {
                    if (item.id === typeVal) {
                        typeName = item.name;
                    }
                })

                let arg = ''

                if (typeVal === 1) {
                    arg = argumentButton.val()
                } else {
                    arg = titleVal
                }

                buttons.push({
                    id: null,
                    title: titleVal,
                    argument: arg,
                    type: typeVal,
                    typeName: typeName,
                    row: row,
                    column: column,
                    deepLink: deepLink.is(':checked'),
                    shareReferralLink: checkBoxShareReferralLink.is(':checked'),
                    shareLink: inputShareLink,
                    shareText: inputShareText,
                })

                renderTable();
            })

            $('.deleteItemBtn').on('click', function (e) {
                deleteButton(e, this)
            })

            $("#uploadButton").click(function () {
                const file = $("#fileInput")[0].files[0];
                mediaGroup.push({
                    file: file
                })
                $("#fileList").append("<a href='#' class='list-group-item'>" + file.name + "</a>");
            });

            $('#createBtn').on('click', function () {
                const data = new FormData(); // Создание экземпляра объекта FormData
                data.append('_token', $('meta[name="csrf-token"]').attr('content'));
                data.append('name', $("#inputName").val());
                data.append('is_protected_content', $('#protectedContent').is(':checked'))

                if (isText) {
                    data.append('text[content]', $('#messageText').val());
                    data.append('text[type]', $('#inputMessageTextType').val());
                    data.append('text[web_page_preview]', $('#webPagePreview').is(':checked'))
                }

                if (isMedia) {
                    data.append('media[file]', $('#mediaFile')[0].files[0])
                    data.append('media[filetype]', $('#inputMessageMediaType').val())
                    data.append('media[caption]', $('#mediaTitle').val())
                }

                if (isMediaGroup && mediaGroup.length > 0) {
                    data.append('media_group[caption]', $('#mediaGroupTitle').val());

                    mediaGroup.forEach(function (item, index) {
                        data.append('media_group[files][' + index + '][file]', item.file)
                    });
                }

                if (buttons.length > 0) {
                    buttons.forEach((item, index) => {
                        data.append('buttons[' + index + '][title]', item.title)
                        data.append('buttons[' + index + '][type]', parseInt(item.type, 10))
                        data.append('buttons[' + index + '][argument]', item.argument)
                        data.append('buttons[' + index + '][row]', parseInt(item.row, 10))
                        data.append('buttons[' + index + '][column]', parseInt(item.column, 10))
                        data.append('buttons[' + index + '][deepLink]', item.deepLink);
                        data.append('buttons[' + index + '][shareReferralLink]', item.shareReferralLink);
                        data.append('buttons[' + index + '][shareLink]', item.shareLink);
                        data.append('buttons[' + index + '][shareText]', item.shareText);
                    })
                }

                fetch('/bot/{{ $botId }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/step/{{ $stepId }}/message', {
                    method: 'POST',
                    body: data // Передача объекта FormData в качестве тела запроса
                })
                    .then(response => {
                        if (response.ok) {
                            response.json().then(data => {
                                if (data.brokeButtonUrl) {
                                    $('.brokeLinkModal').modal('show');
                                } else {
                                    location.reload();
                                }
                            })
                        } else {
                            console.error('Ошибка при обновлении данных');
                        }
                    })
                    .catch(error => {
                        console.error('Ошибка при обновлении данных:', error);
                    });
            });

            $('#buttonType').on('change', function () {
                const selectedValue = parseInt($(this).val(), 10);
                const buttonArgInput = $('#buttonArgBlock');
                const inputDeepLink = $('#checkboxDeepLink');
                const inputShareLink = $('#inputShareLink');
                const inputShareText = $('#inputShareText');
                const checkBoxShareReferralLink = $('#checkBoxShareReferralLink');

                if (selectedValue === buttonCallback) {
                    buttonArgInput.show();
                    inputDeepLink.show()
                } else {
                    buttonArgInput.hide();
                    inputDeepLink.hide()
                }

                if (selectedValue === buttonShare || selectedValue === buttonShareReferralLink) {
                    inputShareLink.show();
                    inputShareText.show();
                } else {
                    inputShareLink.hide();
                    inputShareText.hide();
                }

                if (selectedValue === buttonShareReferralLink) {
                    checkBoxShareReferralLink.show()
                    inputShareLink.hide();
                } else {
                    checkBoxShareReferralLink.hide()
                }
            });

            $('#messageText').on('change', function (e) {
                $('#labelMessageText').text('Текст сообщения (' + $(this).val().length + ' из 4090)');
            })

            $('#mediaTitle').on('change', function (e) {
                $('#labelMediaCaption').text('Текст сообщения (' + $(this).val().length + ' из 1000)');
            })

            $('#mediaGroupTitle').on('change', function (e) {
                $('#labelMediaGroup').text('Текст сообщения (' + $(this).val().length + ' из 1000)');
            })

            $('.closeBrokeLinkModal').on('click', function () {
                $('.brokeLinkModal').modal('hide');
            })

            function deleteButton(e, button) {
                e.preventDefault();
                const itemIterator = $(button).data('item-id');

                if (itemIterator - 1 < buttons.length) {
                    buttons.splice(itemIterator - 1, 1)
                }

                renderTable();
            }

            function renderTable() {
                const $table = $('table[data-reorderable-rows="true"]');
                $table.find('tbody tr').remove();
                $.each(buttons, function (index, data) {
                    const $row = $(createTableRow(data, index));
                    $table.find('tbody').append($row);

                });
                $table.trigger('update');
                $table.find('.deleteItemBtn').click(function (e) {
                    deleteButton(e, this)
                });
            }

            function createTableRow(data, index) {
                return `
                <tr id="${data.row}">
                  <th scope="row">${index + 1}</th>
                  <td>${data.title}</td>
                  <td>${data.typeName}</td>
                  <td>${data.argument}</td>
                  <td>${data.deepLink ? 'Да' : 'Нет'}</td>
                  <td>${data.row}</td>
                  <td>${data.column}</td>
                  <td>
                    <button type="button" class="btn btn-danger btn-sm deleteItemBtn" data-item-id="${index + 1}">Удалить</button>
                </td>
                </tr>
              `;
            }
        });
    </script>
@endsection
