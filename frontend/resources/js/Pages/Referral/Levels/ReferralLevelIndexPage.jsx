import {useState} from "react";
import {Table} from "./Table.jsx";
import {ReferralLevelCreateModal} from "./ReferralLevelCreateModal.jsx";
import styled from "styled-components";

const FooterButtonBlock = styled.div.attrs({
    className: 'mb-3'
})``

export function ReferralLevelIndexPage({data, csrfToken}) {

    const columns = [
        {"name": "№",},
        {"name": "Уровень"},
    ];

    const [levels, setLevel] = useState(data.levels);
    const [showCreateModal, setShowCreateModal] = useState(false);
    const [showEditModal, setShowEditModal] = useState(false);
    const [editReferralSystem, setEditReferralSystem] = useState(null);

    const deleteRow = (objectId) => {
    }

    const editRow = (objectId) => {
    }

    const closeCreateModal = () => {

    }

    const create = (levelNumber) => {
        fetch('/referral-system/levels', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                '_token': csrfToken,
                'levelNumber': levelNumber,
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
        <Table columns={columns} items={levels} deleteAction={deleteRow} editAction={editRow}/>
        {
            showCreateModal && <ReferralLevelCreateModal showForm={showCreateModal} closeAction={closeCreateModal} createAction={create}/>
        }
        <FooterButtonBlock>
            <button className="btn btn-info btn-sm" onClick={e => setShowCreateModal(true)}>Добавить новый уровень
            </button>
        </FooterButtonBlock>
    </>;
}