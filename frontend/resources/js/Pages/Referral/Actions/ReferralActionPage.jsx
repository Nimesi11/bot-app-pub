import {useState} from "react";
import {Table} from "./Table.jsx";
import {ReferralActionEditModal} from "./ReferralActionEditModal.jsx";
import {ReferralActionCreateModal} from "./ReferralActionCreateModal.jsx";
import styled from "styled-components";


const FooterButtonBlock = styled.div.attrs({
    className: 'mb-3'
})``


export function ReferralActionPage({data, csrfToken}) {
    const columns = [
        {"name": "№",},
        {"name": "Событие"},
        {"name": "Событие считается выполненым при получение тега (необзательно)"},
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

    }

    const closeEditModal = () => {
        setShowEditModal(false)
    }

    const update = (id, name, tag) => {
        fetch('/referral-system/actions/' + id, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                '_token': csrfToken,
                'name': name,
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

    const create = (name, tag) => {
        fetch('/referral-system/actions', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                '_token': csrfToken,
                'name': name,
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
            <ReferralActionEditModal showForm={showEditModal} closeAction={closeEditModal} updateAction={update}
                                     editItem={editedItem} tags={tags}
            />
        }
        {
            showCreateModal &&
            <ReferralActionCreateModal showForm={showCreateModal} closeAction={closeCreateModal} createAction={create}
                                       tags={tags} />
        }
        <FooterButtonBlock>
            <button className="btn btn-info btn-sm" onClick={e => setShowCreateModal(true)}>
                Добавить
            </button>
        </FooterButtonBlock>
    </>;
}