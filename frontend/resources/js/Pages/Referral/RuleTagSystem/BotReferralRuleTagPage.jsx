import {useState} from "react";
import {Table} from "./Table.jsx";
import {BotReferralEditModal} from "./BotReferralEditModal.jsx";
import {BotReferralCreateModal} from "./BotReferralCreateModal.jsx";
import styled from "styled-components";


const FooterButtonBlock = styled.div.attrs({
    className: 'mb-3'
})``


export function BotReferralRuleTagPage({data, csrfToken}) {
    const columns = [
        {"name": "№",},
        {"name": "Установить тег"},
        {"name": "При полученииее рефералов"},
        {"name": "При достижении баланса"},
        {"name": "Действие"},
    ];

    const [items, setItems] = useState(data.list);
    const [tags, setTags] = useState(data.tags);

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
        fetch('/referral-system/' + data.botReferralSystemID + '/referral-tag/' + rowId, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                '_token': csrfToken
            }),
        })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'ok') window.location.reload()
            })
            .catch(err => {
                console.log(err.message)
            })
    }

    const closeEditModal = () => {
        setShowEditModal(false)
    }

    const update = (id, tag, numberReferrals, balance) => {
        fetch('/referral-system/' + data.botReferralSystemID + '/referral-tag/' + id, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                '_token': csrfToken,
                'numberReferral': parseInt(numberReferrals, 10),
                'balance': parseFloat(balance),
                'tag': parseInt(tag, 10),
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

    const create = (tag, numberReferrals, balance) => {
        fetch('/referral-system/' + data.botReferralSystemID + '/referral-tag', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                '_token': csrfToken,
                'numberReferral': parseInt(numberReferrals, 10),
                'balance': balance,
                'tag': parseInt(tag, 10),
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
                editItem={editedItem} tags={tags}
            />
        }
        {
            showCreateModal &&
            <BotReferralCreateModal showForm={showCreateModal} closeAction={closeCreateModal} createAction={create}
                                    tags={tags} />
        }
        <FooterButtonBlock>
            <button className="btn btn-info btn-sm" onClick={e => setShowCreateModal(true)}>
                Добавить новое правило
            </button>
        </FooterButtonBlock>
    </>;
}