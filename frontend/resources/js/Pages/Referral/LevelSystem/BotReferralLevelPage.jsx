import {useState} from "react";
import {Table} from "./Table.jsx";
import {BotReferralLevelEditModal} from "./BotReferralLevelEditModal.jsx";
import {BotReferralLevelCreateModal} from "./BotReferralLevelCreateModal.jsx";
import styled from "styled-components";


const FooterButtonBlock = styled.div.attrs({
    className: 'mb-3'
})``


export function BotReferralLevelPage({data, csrfToken}) {
    const columns = [
        {"name": "№",},
        {"name": "Уровень"},
        {"name": "Условие"},
        {"name": "Уведомление"},
        {"name": "Установить тег при достижения уровня"},
        {"name": "Менеджер может открыть уровень"},
        {"name": "Сумма вознаграждения для открытия уровня"},
        {"name": "Количество рефералов для открытия уровня"},
        {"name": "Сумма депозита для открытия уровня"},
        {"name": "Наличие активного тега для открытия уровня"},
        {"name": "Действие"},
    ];

    const [botReferralLevel, setBotReferralLevel] = useState(data.list);
    const [requirements, setLevelRequirements] = useState(data.requirements);
    const [referralLevel, setReferralLevel] = useState(data.levels);
    const [tags, setTags] = useState(data.tags);
    const [steps, setSteps] = useState(data.steps);

    const [showCreateModal, setShowCreateModal] = useState(false);
    const [showEditModal, setShowEditModal] = useState(false);
    const [editedLevel, setEditedLevel] = useState(null)

    const closeCreateModal = () => {
        setShowCreateModal(false)
    }

    const editRow = (rowId) => {
        botReferralLevel.map((item, index) => {
            if (item.id === rowId) {
                setEditedLevel(item)
                setShowEditModal(true)
            }
        })
    }

    const deleteRow = (rowId) => {
    }

    const closeEditModal = () => {
        setShowEditModal(false)
    }

    const update = (id, level, requirement, notification, putTag, manualLevel, reward, countReferral, amountDeposit, existTag) => {
        fetch('/referral-system/' + data.botReferralSystemID + '/referral-level/' + id, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                '_token': csrfToken,
                'level': parseInt(level, 10),
                'requirement': parseInt(requirement, 10),
                'notification': notification !== null ? parseInt(notification, 10) : null,
                'putTag': putTag !== null ? parseInt(putTag) : null,
                'manualLevel': manualLevel === 'true' || manualLevel === true,
                'reward': reward !== null ? parseFloat(reward) : null,
                'countReferral': countReferral !== null ? parseInt(countReferral) : null,
                'amountDeposit': amountDeposit !== null ? parseFloat(amountDeposit) : null,
                'existTag': existTag !== null ? parseInt(existTag) : null,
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

    const create = (level, requirement, notification, putTag, manualLevel, reward, countReferral, amountDeposit, existTag) => {
        fetch('/referral-system/' + data.botReferralSystemID + '/referral-level', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                '_token': csrfToken,
                'level': parseInt(level, 10),
                'requirement': parseInt(requirement, 10),
                'notification': notification !== null ? parseInt(notification, 10) : null,
                'putTag': putTag !== null ? parseInt(putTag) : null,
                'manualLevel': manualLevel === 'true' || manualLevel === true,
                'reward': reward !== null ? parseFloat(reward) : null,
                'countReferral': countReferral !== null ? parseInt(countReferral) : null,
                'amountDeposit': amountDeposit !== null ? parseFloat(amountDeposit) : null,
                'existTag': existTag !== null ? parseInt(existTag) : null,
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
        <Table columns={columns} items={botReferralLevel} deleteAction={deleteRow} editAction={editRow}/>
        {
            showEditModal &&
            <BotReferralLevelEditModal showForm={showEditModal} closeAction={closeEditModal} updateAction={update}
                                       requirements={requirements} referralLevels={referralLevel} tags={tags}
                                       steps={steps} editedLevel={editedLevel}/>
        }
        {
            showCreateModal &&
            <BotReferralLevelCreateModal showForm={showCreateModal} closeAction={closeCreateModal} createAction={create}
                                         requirements={requirements} referralLevels={referralLevel} tags={tags} steps={steps}/>
        }
        <FooterButtonBlock>
            <button className="btn btn-info btn-sm" onClick={e => setShowCreateModal(true)}>
                Добавить новый уровень
            </button>
        </FooterButtonBlock>
    </>;
}