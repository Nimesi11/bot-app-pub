import {useState} from "react";
import {Table} from "./Table.jsx";
import styled from "styled-components";
import {ReferralActionCreateModal} from "./ReferralCreateModal.jsx";
import {ReferralPageHeader} from "./ReferralPageHeader.jsx";
import {ReferralPageFilters} from "./ReferralPageFilters.jsx";
import {ReferralActionEditModal} from "./ReferralEditModal.jsx";

const FooterButtonBlock = styled.div.attrs({
    className: 'mb-3'
})``

export function ReferralPage({data, csrfToken}) {
    const columns = [
        {"name": "№",},
        {"name": "Название"},
        {"name": "Бот"},
        {"name": "Включена"},
        {"name": "Уровни"},
        {"name": "События"},
        {"name": "Теги"},
        {"name": "Действие "},
    ];

    const [referralSystems, setReferralSystemd] = useState(data.systems);
    const [bots, setBots] = useState(data.filters.bots);

    const [showCreateModal, setShowCreateModal] = useState(false);
    const [showEditModal, setShowEditModal] = useState(false);
    const [editReferralSystem, setEditReferralSystem] = useState(null);

    const closeCreateModal = () => {
        setShowCreateModal(false);
    }

    const closeEditModal = () => {
        setShowEditModal(false);
    }

    const create = (name, referralSub, botId) => {
        fetch('/referral-system', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                '_token': csrfToken,
                'name': name,
                'botId': botId,
                'referralSub': referralSub,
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

    const deleteRow = (objectId) => {
        fetch('/referral-system/' + objectId, {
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

    const editRow = (objectId) => {

        referralSystems.map((system, item) => {
            if (system.id === objectId) setEditReferralSystem(system)
        })

        setShowEditModal(true)
    }

    const update = (name, referralSub, botId, enable) => {
        fetch('/referral-system/' + editReferralSystem.id, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                '_token': csrfToken,
                'name': name,
                'botId': botId,
                'referralSub': referralSub,
                'enable': enable,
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
        <ReferralPageHeader/>
        <ReferralPageFilters bots={bots}/>
        <Table columns={columns} items={referralSystems} deleteAction={deleteRow} editAction={editRow}/>
        {
            showCreateModal && <ReferralActionCreateModal showForm={showCreateModal} closeAction={closeCreateModal}
                                                          createAction={create} bots={bots}/>
        }
        {
            showEditModal && <ReferralActionEditModal showForm={showEditModal} closeAction={closeEditModal}
                                                        updateAction={update} bots={bots} referralSystem={editReferralSystem}/>
        }
        <FooterButtonBlock>
            <button className="btn btn-info btn-sm" onClick={e => setShowCreateModal(true)}>Добавить реферальную
                систему
            </button>
        </FooterButtonBlock>
    </>;
}