import {useState} from "react";
import {Table} from "./Table.jsx";
import {BotReferralEditModal} from "./BotReferralEditModal.jsx";
import {BotReferralCreateModal} from "./BotReferralCreateModal.jsx";
import styled from "styled-components";


const FooterButtonBlock = styled.div.attrs({
    className: 'mb-3'
})``


export function BotReferralActionPage({data, csrfToken}) {
    const columns = [
        {"name": "№",},
        {"name": "Событие"},
        {"name": "Уведомление"},
        {"name": "Установить тег"},
        {"name": "Проверить событие по кнопке ( только для подписки)"},
        {"name": "Действие"},
    ];

    const [items, setItems] = useState(data.list);
    const [steps, setSteps] = useState(data.steps);
    const [actions, setActions] = useState(data.actions);
    const [tags, setTags] = useState(data.tags);
    const [buttons, setButtons] = useState(data.buttons);

    const [showCreateModal, setShowCreateModal] = useState(false);
    const [showEditModal, setShowEditModal] = useState(false);
    const [editedItem, setEditItem] = useState(null)

    const closeCreateModal = () => {
        setShowCreateModal(false)
    }

    const editRow = (rowId) => {
        items.map((item, index) => {
            if (item.id === rowId) {
                setEditItem(item)
                setShowEditModal(true)
            }
        })
    }

    const deleteRow = (rowId) => {
    }

    const closeEditModal = () => {
        setShowEditModal(false)
    }

    const update = (id, action, notification, tag, button) => {
        fetch('/referral-system/' + data.botReferralSystemID + '/referral-action/' + id, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                '_token': csrfToken,
                'action': parseInt(action),
                'notification': notification !== null ? parseInt(notification) : null,
                'tag': tag !== null ? parseInt(tag) : null,
                'button': button !== null ? parseInt(button) : null,
            }),
        })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'ok') location.reload();
            })
            .catch(err => {
                console.log(err.message)
            })
    }

    const create = (action, notification, tag, button) => {
        fetch('/referral-system/' + data.botReferralSystemID + '/referral-action', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                '_token': csrfToken,
                'action': parseInt(action),
                'notification': notification !== null ? parseInt(notification) : null,
                'tag': tag !== null ? parseInt(tag) : null,
                'button': button !== null ? parseInt(button) : null,
            }),
        })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'ok') location.reload();
            })
            .catch(err => {
                console.log(err.message)
            })
    }

    return <>
        <Table columns={columns} items={items} deleteAction={deleteRow} editAction={editRow}/>
        {
            showEditModal &&
            <BotReferralEditModal showForm={showEditModal} closeAction={closeEditModal} updateAction={update}
                editItem={editedItem} actions={actions} steps={steps} tags={tags} buttons={buttons}
            />
        }
        {
            showCreateModal &&
            <BotReferralCreateModal showForm={showCreateModal} closeAction={closeCreateModal} createAction={create}
                                    actions={actions} steps={steps} tags={tags} buttons={buttons}/>
        }
        <FooterButtonBlock>
            <button className="btn btn-info btn-sm" onClick={e => setShowCreateModal(true)}>
                Добавить
            </button>
        </FooterButtonBlock>
    </>;
}