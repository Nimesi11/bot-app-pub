import {useState} from "react";
import {Table} from "./Table.jsx";
import {BotReferralEditModal} from "./BotReferralEditModal.jsx";
import {BotReferralCreateModal} from "./BotReferralCreateModal.jsx";
import styled from "styled-components";


const FooterButtonBlock = styled.div.attrs({
    className: 'mb-3'
})``


export function BotReferralActionRewardPage({data, csrfToken}) {
    const columns = [
        {"name": "№",},
        {"name": "Событие"},
        {"name": "Уровень"},
        {"name": "Тип"},
        {"name": "Вознаграждение"},
        {"name": "Действие"},
    ];

    const [items, setItems] = useState(data.list);
    const [levels, setLevels] = useState(data.levels);
    const [types, setTypes] = useState(data.types);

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

    const update = (id, level, type, value) => {
        fetch('/referral-system/' + data.botReferralSystemID +
            '/referral-action/' + data.botReferralSystemActionID +
            '/reward/' + id, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                '_token': csrfToken,
                'level': parseInt(level, 10),
                'type': parseInt(type, 10),
                'value': value,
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

    const create = (level, type, value) => {
        fetch('/referral-system/' + data.botReferralSystemID +
            '/referral-action/' + data.botReferralSystemActionID +
            '/reward', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                '_token': csrfToken,
                'level': parseInt(level, 10),
                'type': parseInt(type, 10),
                'value': value,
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
        <Table columns={columns} items={items} deleteAction={deleteRow} editAction={editRow} />
        {
            showEditModal &&
            <BotReferralEditModal showForm={showEditModal} closeAction={closeEditModal} updateAction={update}
                editItem={editedItem} levels={levels} types={types}
            />
        }

        { showCreateModal &&
            <BotReferralCreateModal showForm={showCreateModal} closeAction={closeCreateModal} createAction={create}
                                    levels={levels} types={types} />
        }
        <FooterButtonBlock>
            <button className="btn btn-info btn-sm" onClick={e => setShowCreateModal(true)}>
                Добавить
            </button>
        </FooterButtonBlock>
    </>;
}